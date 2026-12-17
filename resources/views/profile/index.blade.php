@extends('profile.layout')
@section('title', __('My account'))
@section('account-title', __('Hello, :name', ['name' => $user->name]))

@section('account')
    <div class="row g-3 mb-4">
        <div class="col-sm-4"><a href="{{ route('profile.orders') }}" class="stat d-block text-dark"><div class="text-muted small">{{ __('Orders') }}</div><div class="num">{{ $user->orders_count }}</div></a></div>
        <div class="col-sm-4"><a href="{{ route('wishlist') }}" class="stat d-block text-dark"><div class="text-muted small">{{ __('Wishlist') }}</div><div class="num">{{ $user->wishlists_count }}</div></a></div>
        <div class="col-sm-4"><div class="stat"><div class="text-muted small">{{ __('Reviews') }}</div><div class="num">{{ $user->reviews_count }}</div></div></div>
    </div>
    <div class="card-soft p-4">
        <h5>{{ __('Account details') }}</h5>
        <dl class="row mb-0 mt-3">
            <dt class="col-sm-3">{{ __('Name') }}</dt><dd class="col-sm-9">{{ $user->name }}</dd>
            <dt class="col-sm-3">{{ __('Email') }}</dt><dd class="col-sm-9">{{ $user->email }}</dd>
            <dt class="col-sm-3">{{ __('Member since') }}</dt><dd class="col-sm-9">{{ $user->created_at?->translatedFormat('d F Y') }}</dd>
        </dl>
    </div>
@endsection
