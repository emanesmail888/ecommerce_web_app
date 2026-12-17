<?php

namespace App\View\Composers;

use App\Services\CartService;
use App\Services\CatalogService;
use App\Services\ChatService;
use App\Services\WishlistService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Shared data for the storefront header. The old menu ran raw DB queries
 * inside the Blade file on every page; now categories come from the cache.
 */
class StorefrontComposer
{
    private ?array $data = null;

    public function __construct(
        private CatalogService $catalog,
        private CartService $cart,
        private WishlistService $wishlist,
        private ChatService $chat,
    ) {
    }

    public function compose(View $view): void
    {
        $this->data ??= $this->build();
        $view->with($this->data);
    }

    private function build(): array
    {
        $user = Auth::user();

        return [
            'menuCategories' => $this->catalog->categoryTree(),
            'cartCount' => $this->cart->count(),
            'cartItemsPreview' => $this->cart->content()->take(4),
            'cartTotal' => $this->cart->total(),
            'wishlistCount' => $user ? $this->wishlist->count($user) : 0,
            'chatUnread' => $user ? $this->chat->unreadForUser($user) : 0,
        ];
    }
}
