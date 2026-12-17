@php $unread = auth()->user()->unreadNotifications()->count(); @endphp
<header class="admin-topbar">
    <button class="btn btn-icon btn-light d-lg-none" data-sidebar-toggle aria-label="{{ __('Menu') }}"><i class="fa fa-bars"></i></button>

    <form action="{{ route('product.index') }}" method="GET" class="header-search d-none d-md-block" role="search">
        <i class="fa fa-search"></i>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('Search products by name or code…') }}">
    </form>

    <div class="ms-auto d-flex align-items-center gap-2">
        @foreach (config('shop.locales') as $code => $label)
            @if ($code !== app()->getLocale())
                <a href="{{ route('lang.switch', $code) }}" class="btn btn-sm btn-light" data-no-progress><i class="fa fa-globe me-1"></i>{{ $label }}</a>
            @endif
        @endforeach

        <div class="dropdown">
            <button class="header-icon border-0 bg-transparent" id="bell" data-bs-toggle="dropdown" aria-expanded="false"
                    data-feed="{{ route('admin.notifications.feed') }}" data-poll="{{ config('shop.notifications_poll_ms') }}" aria-label="{{ __('Notifications') }}">
                <i class="fa fa-bell-o fa-lg"></i>
                <span class="count" data-bell-count @if (! $unread) hidden @endif>{{ $unread }}</span>
            </button>
            <div class="dropdown-menu dropdown-menu-end bell-menu">
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                    <strong>{{ __('Notifications') }}</strong>
                    <a href="#" id="bell-read-all" data-url="{{ route('admin.notifications.readAll') }}" class="small">{{ __('Mark all as read') }}</a>
                </div>
                <div id="bell-list"><div class="p-4 text-center"><div class="loader-ring mx-auto" style="width:24px;height:24px;border-width:2px"></div></div></div>
                <a href="{{ route('admin.notifications.index') }}" class="d-block text-center small py-2">{{ __('See all') }}</a>
            </div>
        </div>

        <div class="dropdown">
            <a href="#" class="d-flex align-items-center gap-2 text-dark" data-bs-toggle="dropdown">
                <img src="{{ avatar_url(auth()->user()->avatar) }}" class="header-avatar" alt="">
                <span class="small fw-medium d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fa fa-user me-2"></i>{{ __('My account') }}</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><form action="{{ route('logout') }}" method="POST">@csrf<button class="dropdown-item text-danger"><i class="fa fa-sign-out me-2"></i>{{ __('Logout') }}</button></form></li>
            </ul>
        </div>
    </div>
</header>
