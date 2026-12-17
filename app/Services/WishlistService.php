<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Support\Collection;

class WishlistService
{
    public function add(User $user, int $productId): void
    {
        Wishlist::firstOrCreate(['user_id' => $user->id, 'pro_id' => $productId]);
    }

    public function products(User $user): Collection
    {
        return Product::forCard()->with('hoverImage')
            ->join('wishlists', 'wishlists.pro_id', '=', 'products.id')
            ->where('wishlists.user_id', $user->id)
            ->orderByDesc('wishlists.created_at')
            ->get();
    }

    /** Fixed: the old code deleted this product from EVERY user's wishlist. */
    public function remove(User $user, int $productId): void
    {
        Wishlist::where('user_id', $user->id)->where('pro_id', $productId)->delete();
    }

    public function count(User $user): int
    {
        return Wishlist::where('user_id', $user->id)->count();
    }
}
