<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('description', __('Fashion for women, men and kids – new arrivals every week.'))">
    <title>@hasSection('title')@yield('title') · @endif{{ __('E-Shopper') }}</title>

    {{-- Fonts: preconnect + display=swap so text renders immediately --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if (is_rtl())
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.rtl.min.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('dist/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}?v={{ filemtime(public_path('css/shop.css')) }}">
    @stack('styles')
</head>
<body>
    <div id="top-progress"></div>
    <div id="page-loader" aria-hidden="true"><div class="loader-ring"></div></div>

    @include('front.partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('front.partials.footer')

    <button type="button" class="btn btn-brand btn-icon back-to-top" aria-label="{{ __('Back to top') }}"><i class="fa fa-arrow-up"></i></button>

    @php
        $flash = collect(['success', 'error', 'status', 'warning'])
            ->filter(fn ($k) => session()->has($k))
            ->map(fn ($k) => ['type' => $k === 'error' ? 'error' : 'success', 'message' => session($k)])
            ->values();
    @endphp
    <script>
        window.APP = {
            locale: @json(app()->getLocale()),
            flash: @json($flash),
            currency: (n) => new Intl.NumberFormat(@json(app()->getLocale() === 'ar' ? 'ar-EG' : 'en-US')).format(n) + ' ' + @json(app()->getLocale() === 'ar' ? config('shop.currency_symbol_ar') : config('shop.currency')),
            i18n: {
                added: @json(__('Added to cart')),
                error: @json(__('Something went wrong, please try again.')),
                chat_error: @json(__('Message not sent. Please try again.')),
                photo: @json(__('Photo')),
                chat_image_type: @json(__('Please choose an image.')),
                chat_image_size: @json(__('Image must be 5 MB or less.')),
            },
        };
    </script>
    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
    <script src="{{ asset('js/shop.js') }}?v={{ filemtime(public_path('js/shop.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
