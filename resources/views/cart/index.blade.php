@extends('front.master')
@section('title', __('Cart'))

@section('content')
    <div class="page-head"><div class="container"><h1 class="h2 mb-0">{{ __('Shopping cart') }}</h1></div></div>

    <div class="container py-5">
        @if (session('stockIssues'))
            <div class="alert alert-warning rounded-4">
                <ul class="mb-0">
                    @foreach (session('stockIssues') as $issue)
                        <li>{{ __(':name: you asked for :requested, only :available available.', $issue) }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($cartItems->isEmpty())
            <div class="empty-state">
                <i class="fa fa-shopping-bag"></i>
                <h5>{{ __('Your cart is empty.') }}</h5>
                <p class="text-muted">{{ __('Looks like you have not added anything yet.') }}</p>
                <a href="{{ route('shop') }}" class="btn btn-brand">{{ __('Start shopping') }}</a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card-soft p-3 p-md-4">
                        @foreach ($cartItems as $item)
                            <div class="cart-line d-flex gap-3 align-items-center {{ ! $loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                                <a href="{{ route('product_details', $item->id) }}"><img src="{{ product_image($item->options->img, 'thumb') }}" alt="" loading="lazy"></a>
                                <div class="flex-grow-1">
                                    <a href="{{ route('product_details', $item->id) }}" class="fw-semibold text-dark">{{ \App\Services\CartService::lineName($item) }}</a>
                                    <div class="small text-muted">
                                        @if ($item->options->size){{ __('Size') }}: {{ $item->options->size }}@endif
                                        @if ($item->options->color) · {{ __('Color') }}: {{ __(ucfirst($item->options->color)) }}@endif
                                    </div>
                                    <div class="small mt-1">{{ money($item->price) }}</div>
                                </div>
                                <form action="{{ route('cart_update', $item->rowId) }}" method="POST" data-no-loading>
                                    @csrf @method('PUT')
                                    <div class="qty-input">
                                        <button type="button" data-qty="-1" aria-label="{{ __('Decrease') }}"><i class="fa fa-minus"></i></button>
                                        <input type="number" name="qty" value="{{ $item->qty }}" min="1" max="50" data-autosubmit aria-label="{{ __('Quantity') }}">
                                        <button type="button" data-qty="1" aria-label="{{ __('Increase') }}"><i class="fa fa-plus"></i></button>
                                    </div>
                                </form>
                                <div class="fw-semibold text-nowrap d-none d-md-block" style="min-width:110px; text-align:end">{{ money($item->subtotal) }}</div>
                                <form action="{{ route('cart.remove', $item->rowId) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-icon btn-light" aria-label="{{ __('Remove') }}"><i class="fa fa-trash-o"></i></button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <a href="{{ route('shop') }}" class="btn btn-link mt-3 px-0"><i class="fa fa-angle-{{ is_rtl() ? 'right' : 'left' }} me-1"></i> {{ __('Continue shopping') }}</a>
                </div>

                <div class="col-lg-4">
                    <div class="card-soft p-4 summary">
                        <h5 class="mb-3">{{ __('Order summary') }}</h5>
                        <div class="row-line"><span class="text-muted">{{ __('Subtotal') }}</span><span>{{ money($subtotal) }}</span></div>
                        <div class="row-line"><span class="text-muted">{{ __('Tax') }}</span><span>{{ money($tax) }}</span></div>
                        <div class="row-line"><span class="text-muted">{{ __('Shipping') }}</span><span class="text-success">{{ __('Free') }}</span></div>
                        <div class="row-line total"><span>{{ __('Total') }}</span><span>{{ money($total) }}</span></div>
                        <a href="{{ route('checkout') }}" class="btn btn-brand w-100 mt-3">{{ __('Proceed to checkout') }}</a>
                    </div>
                </div>
            </div>
        @endif

        @if ($suggestions->isNotEmpty())
            <section class="mt-5">
                <div class="section-title"><h2>{{ __('You may also like') }}</h2></div>
                <div class="row g-3 g-md-4">
                    @foreach ($suggestions as $product)
                        <div class="col-6 col-md-3">@include('front.partials.product-card')</div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
