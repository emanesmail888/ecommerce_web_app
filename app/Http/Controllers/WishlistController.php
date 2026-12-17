<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct(private WishlistService $wishlist)
    {
    }

    public function wishlist(Request $request): View
    {
        return view('front.wishList', ['products' => $this->wishlist->products($request->user())]);
    }

    public function addToWishList(Request $request, Product $product): RedirectResponse
    {
        $this->wishlist->add($request->user(), $product->id);

        return back()->with('success', __('Added to your wishlist.'));
    }

    public function removeFromWishlist(Request $request, Product $product): RedirectResponse
    {
        $this->wishlist->remove($request->user(), $product->id);

        return back()->with('success', __('Removed from your wishlist.'));
    }
}
