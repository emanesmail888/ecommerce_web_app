<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ is_rtl() ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@hasSection('title')@yield('title') · @endif{{ __('Admin panel') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if (is_rtl())
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.rtl.min.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('dist/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}?v={{ filemtime(public_path('css/shop.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin">
<div id="top-progress"></div>
<div id="page-loader" aria-hidden="true"><div class="loader-ring"></div></div>

<div class="admin-shell">
    @include('admin.partials.sidebar')

    <div class="d-flex flex-column min-vh-100">
        @include('admin.partials.topbar')
        <main class="admin-content">
            @include('front.partials.errors')
            @yield('content')
        </main>
    </div>
</div>

@php
    $flash = collect(['success', 'error', 'status'])
        ->filter(fn ($k) => session()->has($k))
        ->map(fn ($k) => ['type' => $k === 'error' ? 'error' : 'success', 'message' => session($k)])
        ->values();
@endphp
<script>
    window.APP = {
        locale: @json(app()->getLocale()),
        flash: @json($flash),
        currency: (n) => n,
        i18n: {
            error: @json(__('Something went wrong, please try again.')),
            chat_error: @json(__('Message not sent. Please try again.')),
            photo: @json(__('Photo')),
            chat_image_type: @json(__('Please choose an image.')),
            chat_image_size: @json(__('Image must be 5 MB or less.')),
            no_notifications: @json(__('You are all caught up!')),
        },
    };
</script>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
<script src="{{ asset('js/shop.js') }}?v={{ filemtime(public_path('js/shop.js')) }}" defer></script>
<script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
