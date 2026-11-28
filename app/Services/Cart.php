<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * A tiny shopping cart that lives in the session.
 *
 * The session stores a simple array: [product_id => quantity].
 * Everything else (names, prices) is loaded from the database when needed.
 */
class Cart
{
    private const KEY = 'cart';

    /**
     * Cart lines with product, quantity and line total.
     *
     * @return Collection<int, array{product: Product, quantity: int, line_total: float}>
     */
    public function contents(): Collection
    {
        $items = session()->get(self::KEY, []);

        if (empty($items)) {
            return collect();
        }

        $products = Product::query()
            ->active()
            ->whereIn('id', array_keys($items))
            ->get()
            ->keyBy('id');

        return collect($items)
            ->map(function ($quantity, $productId) use ($products) {
                $product = $products->get((int) $productId);

                if (! $product) {
                    return null;
                }

                $quantity = max(1, (int) $quantity);

                return [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total' => (float) $product->price * $quantity,
                ];
            })
            ->filter()
            ->values();
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $items = session()->get(self::KEY, []);
        $items[$product->id] = ($items[$product->id] ?? 0) + max(1, $quantity);

        session()->put(self::KEY, $items);
    }

    public function update(Product $product, int $quantity): void
    {
        $items = session()->get(self::KEY, []);

        if ($quantity < 1) {
            unset($items[$product->id]);
        } else {
            $items[$product->id] = $quantity;
        }

        session()->put(self::KEY, $items);
    }

    public function remove(Product $product): void
    {
        $items = session()->get(self::KEY, []);
        unset($items[$product->id]);

        session()->put(self::KEY, $items);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return (int) array_sum(session()->get(self::KEY, []));
    }

    public function subtotal(): float
    {
        return (float) $this->contents()->sum('line_total');
    }

    public function isEmpty(): bool
    {
        return $this->contents()->isEmpty();
    }
}
