<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

class Cart
{
    private const SESSION_KEY = 'cart';

    public function items(): Collection
    {
        $quantities = session(self::SESSION_KEY, []);

        if ($quantities === []) {
            return collect();
        }

        return Product::query()
            ->with('category')
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->map(function (Product $product) use ($quantities): Product {
                $product->cart_quantity = (int) $quantities[$product->id];
                $product->cart_line_total = (float) $product->precio * $product->cart_quantity;

                return $product;
            });
    }

    public function quantity(Product $product): int
    {
        return (int) session(self::SESSION_KEY.'.'.$product->id, 0);
    }

    public function put(Product $product, int $quantity): void
    {
        $cart = session(self::SESSION_KEY, []);
        $cart[$product->id] = $quantity;
        session([self::SESSION_KEY => $cart]);
    }

    public function remove(Product $product): void
    {
        $cart = session(self::SESSION_KEY, []);
        unset($cart[$product->id]);
        session([self::SESSION_KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget([self::SESSION_KEY, 'cart_pc_build']);
    }

    public function count(): int
    {
        return array_sum(session(self::SESSION_KEY, []));
    }

    public function subtotal(): float
    {
        return $this->items()->sum('cart_line_total');
    }

    public function hasMonitor(): bool
    {
        return $this->items()->contains(fn (Product $product) => $product->category?->slug === 'monitor');
    }

    public function shippingCost(?string $promotionCode = null): float
    {
        $promotionCode = strtoupper(trim((string) $promotionCode));
        $freeCodes = collect(config('company.shipping.free_codes', []))->map(fn ($code) => strtoupper($code));

        if (config('company.shipping.free_globally') || $freeCodes->contains($promotionCode)) {
            return 0;
        }

        return $this->hasMonitor()
            ? (float) config('company.shipping.with_monitor', 20)
            : (float) config('company.shipping.standard', 15);
    }
}
