<div class="topbar py-2 d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex gap-4">
            <span><i class="fa fa-phone me-1"></i> <span dir="ltr">+20 100 652 2346</span></span>
            <span><i class="fa fa-envelope me-1"></i> eman.info@hotmail.com</span>
        </div>
        <div class="d-flex gap-3 align-items-center">
            <span><i class="fa fa-truck me-1"></i> {{ __('Free shipping on orders over :amount', ['amount' => money(2000)]) }}</span>
            <span class="opacity-50">|</span>
            @foreach (config('shop.locales') as $code => $label)
                @if ($code !== app()->getLocale())
                    <a href="{{ route('lang.switch', $code) }}" data-no-progress><i class="fa fa-globe me-1"></i>{{ $label }}</a>
                @endif
            @endforeach
        </div>
    </div>
</div>

<header class="site-header">
    <div class="container py-3">
        <div class="d-flex align-items-center gap-3 gap-lg-4">
            <button class="btn btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav" aria-label="{{ __('Menu') }}">
                <i class="fa fa-bars"></i>
            </button>

            <a href="{{ route('index') }}" class="brand">E<span>-</span>Shopper</a>

            <form action="{{ route('search') }}" method="GET" class="header-search d-none d-md-block mx-auto" role="search">
                <i class="fa fa-search"></i>
                <input type="search" name="query" value="{{ request('query') }}" class="form-control" placeholder="{{ __('Search for dresses, shirts…') }}" aria-label="{{ __('Search') }}">
            </form>

            <div class="d-flex align-items-center gap-1 ms-auto ms-md-0">
                @auth
                    <a href="{{ route('chat.index') }}" class="header-icon" title="{{ __('Messages') }}">
                        <i class="fa fa-comments-o fa-lg"></i>
                        @if ($chatUnread)<span class="count">{{ $chatUnread }}</span>@endif
                    </a>
                @endauth

                <a href="{{ route('wishlist') }}" class="header-icon" title="{{ __('Wishlist') }}">
                    <i class="fa fa-heart-o fa-lg"></i>
                    @if ($wishlistCount)<span class="count">{{ $wishlistCount }}</span>@endif
                </a>

                <div class="dropdown">
                    <a href="{{ route('cart') }}" class="header-icon" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" title="{{ __('Cart') }}">
                        <i class="fa fa-shopping-bag fa-lg"></i>
                        <span class="count" data-cart-count @if (! $cartCount) hidden @endif>{{ $cartCount }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end mini-cart">
                        @forelse ($cartItemsPreview as $item)
                            <div class="d-flex gap-3 mb-3">
                                <img src="{{ product_image($item->options->img, 'thumb') }}" alt="" loading="lazy">
                                <div class="small flex-grow-1">
                                    <div class="fw-medium">{{ \App\Services\CartService::lineName($item) }}</div>
                                    <div class="text-muted">{{ $item->qty }} × {{ money($item->price) }}</div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small mb-3">{{ __('Your cart is empty.') }}</p>
                        @endforelse
                        <div class="d-flex justify-content-between fw-semibold border-top pt-2 mb-3">
                            <span>{{ __('Total') }}</span><span data-cart-total>{{ money($cartTotal) }}</span>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="{{ route('cart') }}" class="btn btn-outline-brand btn-sm">{{ __('View cart') }}</a>
                            <a href="{{ route('checkout') }}" class="btn btn-brand btn-sm">{{ __('Checkout') }}</a>
                        </div>
                    </div>
                </div>

                @guest
                    <a href="{{ route('login') }}" class="header-icon" title="{{ __('Login') }}"><i class="fa fa-user-o fa-lg"></i></a>
                @else
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-2 ms-1" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ avatar_url(auth()->user()->avatar) }}" class="header-avatar" alt="">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-header">{{ auth()->user()->name }}</li>
                            @if (auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.index') }}"><i class="fa fa-dashboard me-2"></i>{{ __('Admin panel') }}</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fa fa-user me-2"></i>{{ __('My account') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.orders') }}"><i class="fa fa-list-alt me-2"></i>{{ __('My orders') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('chat.index') }}"><i class="fa fa-comments me-2"></i>{{ __('Messages') }}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">@csrf
                                    <button class="dropdown-item text-danger"><i class="fa fa-sign-out me-2"></i>{{ __('Logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>

    <nav class="main-nav d-none d-lg-block">
        <div class="container d-flex align-items-center">
            <a class="nav-link {{ request()->routeIs('index', 'home') ? 'active' : '' }}" href="{{ route('index') }}">{{ __('Home') }}</a>
            <a class="nav-link {{ request()->routeIs('shop') ? 'active' : '' }}" href="{{ route('shop') }}">{{ __('Shop') }}</a>
            <div class="dropdown">
                <a class="nav-link dropdown-toggle {{ request()->routeIs('showProducts', 'filter') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown" aria-expanded="false">{{ __('Categories') }}</a>
                <div class="dropdown-menu mega-menu">
                    <div class="row g-4">
                        @foreach ($menuCategories as $cat)
                            <div class="col-6 col-md-4">
                                <h6><a href="{{ route('showProducts', $cat->id) }}">{{ $cat->display_name }}</a></h6>
                                <ul class="list-unstyled mb-0">
                                    @foreach ($cat->subCategories as $sub)
                                        <li><a href="{{ route('filter', $sub->id) }}">{{ $sub->display_name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <a class="nav-link {{ request()->routeIs('newArrival') ? 'active' : '' }}" href="{{ route('newArrival') }}">{{ __('New arrivals') }}</a>
            <a class="nav-link {{ request()->routeIs('contact_us') ? 'active' : '' }}" href="{{ route('contact_us') }}">{{ __('Contact us') }}</a>
        </div>
    </nav>
</header>

{{-- Mobile menu --}}
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav">
    <div class="offcanvas-header border-bottom">
        <a href="{{ route('index') }}" class="brand fs-4 fw-bold text-dark">E-Shopper</a>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="{{ __('Close') }}"></button>
    </div>
    <div class="offcanvas-body">
        <form action="{{ route('search') }}" method="GET" class="header-search mb-3" role="search">
            <i class="fa fa-search"></i>
            <input type="search" name="query" class="form-control" placeholder="{{ __('Search') }}">
        </form>
        <nav class="nav flex-column account-nav">
            <a class="nav-link" href="{{ route('index') }}">{{ __('Home') }}</a>
            <a class="nav-link" href="{{ route('shop') }}">{{ __('Shop') }}</a>
            <a class="nav-link" href="{{ route('newArrival') }}">{{ __('New arrivals') }}</a>
            @foreach ($menuCategories as $cat)
                <a class="nav-link" href="{{ route('showProducts', $cat->id) }}">{{ $cat->display_name }}</a>
            @endforeach
            <a class="nav-link" href="{{ route('contact_us') }}">{{ __('Contact us') }}</a>
        </nav>
        <hr>
        @foreach (config('shop.locales') as $code => $label)
            <a href="{{ route('lang.switch', $code) }}" class="btn btn-sm {{ $code === app()->getLocale() ? 'btn-ink' : 'btn-outline-brand' }}">{{ $label }}</a>
        @endforeach
    </div>
</div>
