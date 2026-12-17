<?php

return [
    // Languages offered in the switcher (code => native name)
    'locales' => [
        'en' => 'English',
        'ar' => 'العربية',
    ],

    'rtl_locales' => ['ar'],

    'currency' => env('SHOP_CURRENCY', 'EGP'),
    'currency_symbol_ar' => 'ج.م',

    'per_page' => 12,

    // How long catalog data stays cached (seconds). The cache is also flushed
    // automatically whenever a product / category / property / review changes.
    'cache_ttl' => (int) env('CATALOG_CACHE_TTL', 3600),

    'images' => [
        'quality' => (int) env('WEBP_QUALITY', 80),
        'max_width' => 1200,   // full-size image
        'thumb_width' => 400,  // listing cards
    ],

    // Chat polling interval in milliseconds
    'chat_poll_ms' => 4000,
    'notifications_poll_ms' => 20000,
];
