<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ChatController as AdminChatController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\NewsletterController;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Language
|--------------------------------------------------------------------------
*/
Route::get('lang/{locale}', LocaleController::class)->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Storefront
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [HomeController::class, 'shop'])->name('shop');
Route::get('/items/{id}', [HomeController::class, 'showProducts'])->whereNumber('id')->name('showProducts');
Route::get('/products/{id}', [HomeController::class, 'filter'])->whereNumber('id')->name('filter');
Route::get('/newArrival', [HomeController::class, 'newArrival'])->name('newArrival');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/product_details/{id}', [HomeController::class, 'product_details'])->whereNumber('id')->name('product_details');
Route::get('/selectSize', [HomeController::class, 'selectSize'])->name('selectSize');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact_us');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::redirect('/about', '/contact');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/{product}', [CartController::class, 'store'])->whereNumber('product')->name('cart.add');
Route::put('/cart/update/{rowId}', [CartController::class, 'update'])->name('cart_update');
Route::delete('/cart/{rowId}', [CartController::class, 'destroy'])->name('cart.remove');

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->name('newsletter.store');

Auth::routes();

/*
|--------------------------------------------------------------------------
| Signed-in customers
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/makeCheckout', [CheckoutController::class, 'makeCheckout'])->name('makeCheckout');

    // Payment gateways (return / cancel URLs for redirect-based providers)
    Route::get('/payment/{order}/{gateway}/return', [PaymentController::class, 'return'])->name('payment.return');
    Route::get('/payment/{order}/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
    Route::get('/thank-you', [ProfileController::class, 'thankyou'])->name('profile.thankyou');

    Route::get('/wishlist', [WishlistController::class, 'wishlist'])->name('wishlist');
    Route::post('/wishlist/{product}', [WishlistController::class, 'addToWishList'])->name('addToWishList');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'removeFromWishlist'])->name('removeFromWishlist');

    Route::post('/reviews/{product}', [ProductReviewController::class, 'storeReview'])->middleware('throttle:10,1')->name('review.store');
    Route::delete('/reviews/{review}', [ProductReviewController::class, 'deleteReview'])->name('review.destroy');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::get('/orders', [ProfileController::class, 'orders'])->name('profile.orders');
    Route::get('/address', [ProfileController::class, 'address'])->name('profile.address');
    Route::put('/updateAddress', [ProfileController::class, 'updateAddress'])->name('updateAddress');
    Route::get('/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::put('/updatePassword', [ProfileController::class, 'updatePassword'])->name('updatePassword');
    Route::get('/profile/avatar', [ProfileController::class, 'imageProfileForm'])->name('imageProfileForm');
    Route::put('/profile/avatar', [ProfileController::class, 'updateProfileImage'])->name('updateProfileImage');

    // Product chat with the shop
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/start/{product?}', [ChatController::class, 'start'])->name('chat.start');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/chat/{conversation}/messages', [ChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/{conversation}/messages', [ChatController::class, 'send'])->middleware('throttle:30,1')->name('chat.send');
});

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('admin.index');

    Route::resource('product', ProductController::class);
    Route::resource('category', CategoryController::class)->except('create');

    Route::patch('product/{id}/sale', [ProductController::class, 'addSale'])->name('addSale');
    Route::put('product/{id}/image', [ProductController::class, 'updateProductImage'])->name('updateProductImage');
    Route::delete('product-images/{id}', [ProductController::class, 'deleteImage'])->name('product.images.destroy');
    Route::patch('product-images/{id}/main', [ProductController::class, 'makeMainImage'])->name('product.images.main');
    Route::get('addProperty/{id}', [ProductController::class, 'addProperty'])->name('addProperty');
    Route::post('sumbitProperty/{id}', [ProductController::class, 'storeProductProperty'])->name('sumbitProperty');
    Route::get('editProperty/{id}', [ProductController::class, 'editProperty'])->name('editProperty');
    Route::put('updateProperty/{id}', [ProductController::class, 'updateProductProperty'])->name('updateProperty');
    Route::delete('deleteProperty/{id}', [ProductController::class, 'deleteProductProperty'])->name('deleteProperty');

    Route::name('admin.')->group(function () {
        Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}', [OrderController::class, 'update'])->name('orders.update');

        Route::get('chat', [AdminChatController::class, 'index'])->name('chat.index');
        Route::get('chat/{conversation}', [AdminChatController::class, 'show'])->name('chat.show');
        Route::get('chat/{conversation}/messages', [AdminChatController::class, 'messages'])->name('chat.messages');
        Route::post('chat/{conversation}/messages', [AdminChatController::class, 'send'])->name('chat.send');
        Route::patch('chat/{conversation}/close', [AdminChatController::class, 'close'])->name('chat.close');

        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
        Route::post('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
        Route::get('notifications/{id}', [NotificationController::class, 'read'])->name('notifications.read');

        Route::get('contacts', [AdminContactController::class, 'index'])->name('contacts.index');
    });
});
