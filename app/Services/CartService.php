<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\Product;
use App\Models\ProductProperty;
use Gloudemans\Shoppingcart\CartItem;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Collection;

/**
 * Thin wrapper around the shopping-cart package.
 * Prices are always resolved on the server (never trusted from the browser).
 */
class CartService
{
    public function content(): Collection
    {
        return Cart::content();
    }

    public function count(): int
    {
        return (int) Cart::count();
    }

    public function subtotal(): float
    {
        return (float) Cart::subtotal(2, '.', '');
    }

    public function tax(): float
    {
        return (float) Cart::tax(2, '.', '');
    }

    public function total(): float
    {
        return (float) Cart::total(2, '.', '');
    }

    public function add(Product $product, int $qty = 1, ?string $size = null, ?string $color = null): CartItem
    {
        $qty = max(1, $qty);
        $price = $product->final_price;

        // A size/color combination can have its own price.
        if ($size && $color) {
            $variant = ProductProperty::where('product_id', $product->id)
                ->where('size', $size)
                ->where('color', $color)
                ->first();

            if ($variant) {
                $price = $variant->product_price;
            } else {
                $size = $color = null; // unknown combination – ignore it
            }
        }

        $alreadyInCart = $this->quantityOf($product->id);
        if ($alreadyInCart + $qty > $product->stock) {
            throw new InsufficientStockException([[
                'product_id' => $product->id,
                'name' => $product->display_name,
                'requested' => $alreadyInCart + $qty,
                'available' => $product->stock,
            ]]);
        }

        return Cart::add($product->id, $product->pro_name, $qty, $price, 0, [
            'img' => $product->image,
            'name_ar' => $product->pro_name_ar,
            'size' => $size,
            'color' => $color,
        ]);
    }

    public function update(string $rowId, int $qty): void
    {
        $item = Cart::get($rowId);
        $product = Product::findOrFail($item->id);

        $otherRows = $this->quantityOf($product->id) - $item->qty;
        if ($otherRows + $qty > $product->stock) {
            throw new InsufficientStockException([[
                'product_id' => $product->id,
                'name' => $product->display_name,
                'requested' => $otherRows + $qty,
                'available' => $product->stock,
            ]]);
        }

        Cart::update($rowId, $qty);
    }

    public function remove(string $rowId): void
    {
        Cart::remove($rowId);
    }

    public function clear(): void
    {
        Cart::destroy();
    }

    /**
     * Lines whose quantity is above the current stock.
     * Loads every product in ONE query (the old code ran one query per line).
     */
    public function stockIssues(): array
    {
        $requested = $this->content()->groupBy('id')->map(fn ($rows) => $rows->sum('qty'));

        if ($requested->isEmpty()) {
            return [];
        }

        $products = Product::whereIn('id', $requested->keys())->get(['id', 'pro_name', 'pro_name_ar', 'stock'])->keyBy('id');

        $issues = [];
        foreach ($requested as $productId => $qty) {
            $available = $products[$productId]->stock ?? 0;
            if ($qty > $available) {
                $issues[] = [
                    'product_id' => (int) $productId,
                    'name' => $products[$productId]?->display_name ?? '#'.$productId,
                    'requested' => (int) $qty,
                    'available' => (int) $available,
                ];
            }
        }

        return $issues;
    }

    /** Display name of a cart line in the current language. */
    public static function lineName(CartItem $item): string
    {
        return app()->getLocale() === 'ar' && filled($item->options->name_ar) ? $item->options->name_ar : $item->name;
    }

    private function quantityOf(int $productId): int
    {
        return (int) $this->content()->where('id', $productId)->sum('qty');
    }
}
