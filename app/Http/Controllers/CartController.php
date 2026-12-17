<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Http\Requests\CartAddRequest;
use App\Models\Product;
use App\Services\CartService;
use App\Services\CatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function index(CatalogService $catalog): View
    {
        return view('cart.index', [
            'cartItems' => $this->cart->content(),
            'subtotal' => $this->cart->subtotal(),
            'tax' => $this->cart->tax(),
            'total' => $this->cart->total(),
            'suggestions' => $catalog->featured(4),
        ]);
    }

    /** Add to cart – used by product cards (qty 1) and the product page (size/color/qty). */
    public function store(CartAddRequest $request, Product $product): RedirectResponse|JsonResponse
    {
        try {
            $this->cart->add($product, (int) $request->input('qty', 1), $request->input('size'), $request->input('color'));
        } catch (InsufficientStockException $e) {
            return $this->respond($request, false, __('Only :stock items of this product are available.', ['stock' => $product->stock]));
        }

        return $this->respond($request, true, __(':name was added to your cart.', ['name' => $product->display_name]));
    }

    public function update(Request $request, string $rowId): RedirectResponse
    {
        $request->validate(['qty' => 'required|integer|min:1|max:50']);

        try {
            $this->cart->update($rowId, (int) $request->qty);
        } catch (InsufficientStockException $e) {
            return back()->with('error', __('Only :stock items of this product are available.', ['stock' => $e->issues[0]['available']]));
        }

        return back()->with('success', __('Cart updated.'));
    }

    public function destroy(string $rowId): RedirectResponse
    {
        $this->cart->remove($rowId);

        return back()->with('success', __('Item removed from your cart.'));
    }

    private function respond(Request $request, bool $ok, string $message): RedirectResponse|JsonResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $ok,
                'message' => $message,
                'count' => $this->cart->count(),
                'total' => money($this->cart->total()),
            ], $ok ? 200 : 422);
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }
}
