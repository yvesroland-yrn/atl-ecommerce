<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Panier stocké en session : [product_id => quantité]. Les prix sont toujours relus en base.
 */
class Cart
{
    private const KEY = 'cart';

    public function raw(): array
    {
        return session(self::KEY, []);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $items = $this->raw();
        $items[$product->id] = min(($items[$product->id] ?? 0) + $quantity, $product->stock);
        session([self::KEY => array_filter($items)]);
    }

    public function update(Product $product, int $quantity): void
    {
        $items = $this->raw();
        $items[$product->id] = max(0, min($quantity, $product->stock));
        session([self::KEY => array_filter($items)]);
    }

    public function remove(int $productId): void
    {
        $items = $this->raw();
        unset($items[$productId]);
        session([self::KEY => $items]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    /** @return Collection<int, object{product: Product, quantity: int, total: int}> */
    public function lines(): Collection
    {
        $items = $this->raw();
        if (! $items) {
            return collect();
        }

        return Product::published()->whereIn('id', array_keys($items))->get()
            ->map(function (Product $p) use ($items) {
                $unit = $p->unitPriceFor(auth()->user(), $items[$p->id]);

                return (object) [
                    'product' => $p,
                    'quantity' => $items[$p->id],
                    'unit_price' => $unit,
                    'wholesale' => $unit < $p->price && auth()->user()?->isWholesaler(),
                    'total' => $unit * $items[$p->id],
                ];
            })->values();
    }

    public function subtotal(): int
    {
        return (int) $this->lines()->sum('total');
    }
}
