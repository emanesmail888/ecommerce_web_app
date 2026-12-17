@extends('front.master')
@section('title', __('Wishlist'))

@section('content')
    <div class="page-head"><div class="container"><h1 class="h2 mb-0">{{ __('My wishlist') }}</h1></div></div>
    <div class="container py-5">
        @if ($products->isEmpty())
            <div class="empty-state">
                <i class="fa fa-heart-o"></i>
                <h5>{{ __('Your wishlist is empty') }}</h5>
                <p class="text-muted">{{ __('Tap the heart on any product to save it for later.') }}</p>
                <a href="{{ route('shop') }}" class="btn btn-brand">{{ __('Start shopping') }}</a>
            </div>
        @else
            <div class="row g-3 g-md-4">
                @foreach ($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        @include('front.partials.product-card')
                        <form action="{{ route('removeFromWishlist', $product->id) }}" method="POST" class="mt-2">
                            @csrf @method('DELETE')
                            <button class="btn btn-link btn-sm text-danger p-0"><i class="fa fa-trash me-1"></i>{{ __('Remove') }}</button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
