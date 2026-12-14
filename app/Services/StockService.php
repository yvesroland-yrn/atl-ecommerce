<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Seul point d'entrée pour modifier le stock (site, comptoir, entrées, inventaire) :
 * chaque changement crée un mouvement tracé avec le stock après opération.
 */
class StockService
{
    /** Applique un mouvement signé (+ entrée, - sortie), dans la transaction courante. */
    public function move(Product $product, string $type, int $delta, ?User $user, array $attributes = []): StockMovement
    {
        $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

        $new = $locked->stock + $delta;
        if ($new < 0) {
            throw ValidationException::withMessages([
                'quantity' => "Stock insuffisant pour « {$locked->title} » : {$locked->stock} disponible(s).",
            ]);
        }

        $locked->stock = $new;
        $locked->save();
        $product->stock = $new;

        return StockMovement::create(array_merge($attributes, [
            'product_id' => $locked->id,
            'user_id' => $user?->id,
            'type' => $type,
            'quantity' => $delta,
            'stock_after' => $new,
        ]));
    }

    public function entry(Product $product, int $quantity, ?User $user, array $attributes = []): StockMovement
    {
        return DB::transaction(function () use ($product, $quantity, $user, $attributes) {
            $movement = $this->move($product, 'entree', abs($quantity), $user, $attributes);
            if (! empty($attributes['unit_price'])) {
                Product::whereKey($product->id)->update(['purchase_price' => $attributes['unit_price']]);
            }

            return $movement;
        });
    }

    public function exit(Product $product, int $quantity, ?User $user, string $reason): StockMovement
    {
        return DB::transaction(fn () => $this->move($product, 'sortie', -abs($quantity), $user, ['reason' => $reason]));
    }

    public function adjust(Product $product, int $counted, ?User $user, ?string $reason = null): ?StockMovement
    {
        return DB::transaction(function () use ($product, $counted, $user, $reason) {
            $current = Product::whereKey($product->id)->lockForUpdate()->value('stock');
            $delta = $counted - $current;

            return $delta === 0 ? null : $this->move($product, 'ajustement', $delta, $user, ['reason' => $reason ?: 'Inventaire']);
        });
    }

    /** @param array<int, array{product_id:int, quantity:int}> $lines */
    public function sell(array $lines, User $user, array $data): Sale
    {
        return DB::transaction(function () use ($lines, $user, $data) {
            $merged = [];
            foreach ($lines as $line) {
                $id = (int) $line['product_id'];
                $merged[$id] = ($merged[$id] ?? 0) + (int) $line['quantity'];
            }

            $products = Product::whereIn('id', array_keys($merged))->get()->keyBy('id');
            $subtotal = 0;
            foreach ($merged as $id => $qty) {
                $subtotal += $products[$id]->price * $qty;
            }

            $discount = min((int) ($data['discount'] ?? 0), $subtotal);
            $total = $subtotal - $discount;
            $paid = $data['payment_method'] === 'especes' ? (int) ($data['amount_paid'] ?? $total) : $total;
            if ($paid < $total) {
                throw ValidationException::withMessages(['amount_paid' => 'Le montant reçu est inférieur au total à payer.']);
            }

            $sale = Sale::create([
                'number' => $this->nextNumber(),
                'user_id' => $user->id,
                'customer_name' => $data['customer_name'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $data['payment_method'],
                'amount_paid' => $paid,
                'change_due' => $paid - $total,
                'status' => 'validee',
            ]);

            foreach ($merged as $id => $qty) {
                $product = $products[$id];
                $sale->items()->create([
                    'product_id' => $id, 'quantity' => $qty,
                    'unit_price' => $product->price, 'line_total' => $product->price * $qty,
                ]);
                $this->move($product, 'vente', -$qty, $user, [
                    'sale_id' => $sale->id, 'unit_price' => $product->price, 'reason' => 'Vente '.$sale->number,
                ]);
            }

            return $sale->load('items.product');
        });
    }

    public function cancelSale(Sale $sale, User $user): Sale
    {
        return DB::transaction(function () use ($sale, $user) {
            $sale = Sale::whereKey($sale->id)->lockForUpdate()->firstOrFail();
            if ($sale->isCancelled()) {
                throw ValidationException::withMessages(['sale' => 'Cette vente est déjà annulée.']);
            }
            foreach ($sale->items()->with('product')->get() as $item) {
                $this->move($item->product, 'annulation', $item->quantity, $user, [
                    'sale_id' => $sale->id, 'reason' => 'Annulation '.$sale->number,
                ]);
            }
            $sale->update(['status' => 'annulee', 'cancelled_at' => now()]);

            return $sale;
        });
    }

    private function nextNumber(): string
    {
        $prefix = 'V-'.now()->format('Ymd').'-';
        $last = Sale::where('number', 'like', $prefix.'%')->lockForUpdate()->orderByDesc('number')->value('number');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
