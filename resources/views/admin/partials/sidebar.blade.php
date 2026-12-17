@php
    $chatCount = app(\App\Services\ChatService::class)->unreadForAdmins();
    $link = fn ($pattern) => request()->routeIs($pattern) ? 'active' : '';
@endphp
<aside class="admin-sidebar">
    <a href="{{ route('admin.index') }}" class="brand">E<span>-</span>Shopper</a>
    <nav class="nav flex-column gap-1">
        <a class="nav-link {{ $link('admin.index') }}" href="{{ route('admin.index') }}"><i class="fa fa-th-large fa-fw"></i>{{ __('Dashboard') }}</a>

        <div class="label">{{ __('Catalog') }}</div>
        <a class="nav-link {{ $link('product.index') }}" href="{{ route('product.index') }}"><i class="fa fa-cubes fa-fw"></i>{{ __('Products') }}</a>
        <a class="nav-link {{ $link('product.create') }}" href="{{ route('product.create') }}"><i class="fa fa-plus-square fa-fw"></i>{{ __('Add product') }}</a>
        <a class="nav-link {{ $link('category.*') }}" href="{{ route('category.index') }}"><i class="fa fa-sitemap fa-fw"></i>{{ __('Categories') }}</a>

        <div class="label">{{ __('Sales') }}</div>
        <a class="nav-link {{ $link('admin.orders.*') }}" href="{{ route('admin.orders.index') }}"><i class="fa fa-shopping-bag fa-fw"></i>{{ __('Orders') }}</a>

        <div class="label">{{ __('Customers') }}</div>
        <a class="nav-link {{ $link('admin.chat.*') }}" href="{{ route('admin.chat.index') }}">
            <i class="fa fa-comments fa-fw"></i>{{ __('Product chat') }}
            <span class="badge rounded-pill text-bg-danger" data-chat-count @if (! $chatCount) hidden @endif>{{ $chatCount }}</span>
        </a>
        <a class="nav-link {{ $link('admin.contacts.*') }}" href="{{ route('admin.contacts.index') }}"><i class="fa fa-envelope fa-fw"></i>{{ __('Contact messages') }}</a>
        <a class="nav-link {{ $link('admin.notifications.*') }}" href="{{ route('admin.notifications.index') }}"><i class="fa fa-bell fa-fw"></i>{{ __('Notifications') }}</a>

        <div class="label">{{ __('Store') }}</div>
        <a class="nav-link" href="{{ route('index') }}" target="_blank"><i class="fa fa-external-link fa-fw"></i>{{ __('View store') }}</a>
    </nav>
</aside>
