<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private StockService $stock) {}

    /**
     * Crée la commande à partir du panier : prix relus en base, stock vérifié et réservé dans une transaction.
     *
     * @param  array<int, int>  $items  product_id => quantité
     */
    public function place(User $user, array $items, array $data): Order
    {
        if (! $items) {
            throw ValidationException::withMessages(['cart' => 'Votre panier est vide.']);
        }

        return DB::transaction(function () use ($user, $items, $data) {
            $products = Product::whereIn('id', array_keys($items))->lockForUpdate()->get()->keyBy('id');

            $subtotal = 0;
            foreach ($items as $id => $qty) {
                $product = $products[$id] ?? null;
                if (! $product || ! $product->is_published) {
                    throw ValidationException::withMessages(['cart' => 'Un article de votre panier n\'est plus disponible.']);
                }
                if ($product->stock < $qty) {
                    throw ValidationException::withMessages(['cart' => "Stock insuffisant pour « {$product->title} » ({$product->stock} disponible(s))."]);
                }
                $subtotal += $product->unitPriceFor($user, $qty) * $qty;
            }

            $shipping = $data['delivery_method'] === 'livraison' ? config('shop.shipping_fee') : 0;

            $order = Order::create([
                'number' => $this->nextNumber(),
                'user_id' => $user->id,
                'status' => 'en_attente',
                'delivery_method' => $data['delivery_method'],
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total' => $subtotal + $shipping,
                'payment_method' => $data['delivery_method'] === 'livraison' ? 'a_la_livraison' : 'en_boutique',
                'notes' => $data['notes'] ?? null,
                'is_wholesale' => $user->isWholesaler(),
            ]);

            foreach ($items as $id => $qty) {
                $product = $products[$id];
                $unit = $product->unitPriceFor($user, $qty);
                $order->items()->create([
                    'product_id' => $id,
                    'title' => $product->title,
                    'unit_price' => $unit,
                    'quantity' => $qty,
                    'line_total' => $unit * $qty,
                ]);
                $this->stock->move($product, 'commande', -$qty, $user, [
                    'order_id' => $order->id, 'unit_price' => $unit, 'reason' => 'Commande '.$order->number,
                ]);
            }

            return $order;
        });
    }

    /** Change le statut ; une annulation remet les articles en stock (une seule fois). */
    public function changeStatus(Order $order, string $status, ?User $by = null): Order
    {
        return DB::transaction(function () use ($order, $status, $by) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if ($order->status === $status) {
                return $order;
            }
            if ($order->status === 'annulee') {
                throw ValidationException::withMessages(['status' => 'Une commande annulée ne peut plus changer de statut.']);
            }

            if ($status === 'annulee') {
                foreach ($order->items as $item) {
                    if ($item->product_id && ($product = Product::find($item->product_id))) {
                        $this->stock->move($product, 'annulation', $item->quantity, $by, [
                            'order_id' => $order->id, 'reason' => 'Annulation commande '.$order->number,
                        ]);
                    }
                }
            }

            $order->update(['status' => $status]);

            return $order;
        });
    }

    private function nextNumber(): string
    {
        $prefix = 'CMD-'.now()->format('Ymd').'-';
        $last = Order::where('number', 'like', $prefix.'%')->lockForUpdate()->orderByDesc('number')->value('number');
        $seq = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix.str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
