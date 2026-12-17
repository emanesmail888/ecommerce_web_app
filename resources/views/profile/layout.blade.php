@extends('front.master')

@section('content')
    <div class="page-head"><div class="container"><h1 class="h2 mb-0">@yield('account-title')</h1></div></div>
    <div class="container py-5">
        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="card-soft p-3">
                    <div class="text-center p-3">
                        <img src="{{ avatar_url(auth()->user()->avatar) }}" class="account-avatar mb-2" alt="">
                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                        <div class="small text-muted">{{ auth()->user()->email }}</div>
                    </div>
                    <nav class="nav flex-column account-nav">
                        <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}"><i class="fa fa-user fa-fw"></i>{{ __('My account') }}</a>
                        <a class="nav-link {{ request()->routeIs('profile.orders') ? 'active' : '' }}" href="{{ route('profile.orders') }}"><i class="fa fa-list-alt fa-fw"></i>{{ __('My orders') }}</a>
                        <a class="nav-link {{ request()->routeIs('chat.*') ? 'active' : '' }}" href="{{ route('chat.index') }}"><i class="fa fa-comments fa-fw"></i>{{ __('Messages') }}</a>
                        <a class="nav-link {{ request()->routeIs('profile.address') ? 'active' : '' }}" href="{{ route('profile.address') }}"><i class="fa fa-map-marker fa-fw"></i>{{ __('My address') }}</a>
                        <a class="nav-link {{ request()->routeIs('imageProfileForm') ? 'active' : '' }}" href="{{ route('imageProfileForm') }}"><i class="fa fa-camera fa-fw"></i>{{ __('Profile picture') }}</a>
                        <a class="nav-link {{ request()->routeIs('profile.password') ? 'active' : '' }}" href="{{ route('profile.password') }}"><i class="fa fa-key fa-fw"></i>{{ __('Change password') }}</a>
                    </nav>
                </div>
            </aside>
            <div class="col-lg-9">
                @include('front.partials.errors')
                @yield('account')
            </div>
        </div>
    </div>
@endsection
