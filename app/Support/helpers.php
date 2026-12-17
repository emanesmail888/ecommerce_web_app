<?php

use App\Services\ImageService;

if (! function_exists('money')) {
    /** Format an amount in the shop currency, e.g. "1,250.00 EGP" / "1,250.00 ج.م". */
    function money(float|int|string|null $amount): string
    {
        $value = number_format((float) preg_replace('/[^0-9.\-]/', '', (string) $amount), 2);

        return app()->getLocale() === 'ar'
            ? $value.' '.config('shop.currency_symbol_ar')
            : $value.' '.config('shop.currency');
    }
}

if (! function_exists('product_image')) {
    /** Public URL of a product image; $size is "full" or "thumb". Falls back to the original file. */
    function product_image(?string $file, string $size = 'full'): string
    {
        return app(ImageService::class)->url('products', $file, $size);
    }
}

if (! function_exists('avatar_url')) {
    function avatar_url(?string $file): string
    {
        return app(ImageService::class)->url('uploads/avatars', $file ?: 'default.png', 'full');
    }
}

if (! function_exists('is_rtl')) {
    function is_rtl(): bool
    {
        return in_array(app()->getLocale(), config('shop.rtl_locales', ['ar']), true);
    }
}
