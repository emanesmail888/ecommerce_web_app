@extends('front.master')

@section('content')
    {{-- Hero: slides use the latest products so it never shows stale artwork --}}
    <section class="hero py-5">
        <div class="container">
            <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
                <div class="carousel-inner">
                    @foreach ($featured->take(3) as $slide)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <div class="row align-items-center g-5">
                                <div class="col-lg-6 order-2 order-lg-1">
                                    <span class="eyebrow">{{ __('New season collection') }}</span>
                                    <h1 class="my-3">{{ $loop->first ? __('Dress up every moment') : ($loop->index === 1 ? __('Style that fits your story') : __('Made for celebrations')) }}</h1>
                                    <p class="text-muted fs-5 mb-4">{{ \Illuminate\Support\Str::limit($slide->display_name, 60) }} — {{ __('now from :price', ['price' => money($slide->final_price)]) }}</p>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('product_details', $slide->id) }}" class="btn btn-brand btn-lg">{{ __('Shop now') }}</a>
                                        <a href="{{ route('newArrival') }}" class="btn btn-outline-brand btn-lg">{{ __('New arrivals') }}</a>
                                    </div>
                                </div>
                                <div class="col-lg-5 offset-lg-1 order-1 order-lg-2">
                                    <img src="{{ product_image($slide->image) }}" class="hero-img" alt="{{ $slide->display_name }}"
                                         @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if ($featured->count() > 1)
                    <div class="carousel-indicators position-static mt-4 mb-0 justify-content-start">
                        @foreach ($featured->take(3) as $slide)
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}" aria-label="{{ __('Slide :n', ['n' => $loop->iteration]) }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="bg-surface border-bottom py-4 feature-strip">
        <div class="container">
            <div class="row g-4">
                <div class="col-6 col-lg-3 item"><i class="fa fa-truck"></i><div><div class="fw-semibold">{{ __('Fast delivery') }}</div><small class="text-muted">{{ __('All over Egypt') }}</small></div></div>
                <div class="col-6 col-lg-3 item"><i class="fa fa-refresh"></i><div><div class="fw-semibold">{{ __('Easy returns') }}</div><small class="text-muted">{{ __('Within 14 days') }}</small></div></div>
                <div class="col-6 col-lg-3 item"><i class="fa fa-lock"></i><div><div class="fw-semibold">{{ __('Secure payment') }}</div><small class="text-muted">{{ __('Cash or PayPal') }}</small></div></div>
                <div class="col-6 col-lg-3 item"><i class="fa fa-comments"></i><div><div class="fw-semibold">{{ __('Ask us anything') }}</div><small class="text-muted">{{ __('Chat about any product') }}</small></div></div>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="section-title">
            <div><h2>{{ __('Shop by category') }}</h2><p>{{ __('Find exactly what you are looking for') }}</p></div>
        </div>
        <div class="row g-3">
            @foreach ($categories as $category)
                <div class="col-6 col-md-4 col-lg">
                    <a href="{{ route('showProducts', $category->id) }}" class="category-tile">
                        <span class="icon"><i class="fa fa-tag"></i></span>
                        <div class="fw-semibold">{{ $category->display_name }}</div>
                        <small class="text-muted">{{ trans_choice(':count product|:count products', $category->products_count) }}</small>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    <section class="container pb-5">
        <div class="section-title">
            <div><h2>{{ __('Latest products') }}</h2><p>{{ __('Fresh styles just added to the store') }}</p></div>
            <a href="{{ route('shop') }}" class="btn btn-outline-brand btn-sm">{{ __('View all') }} <i class="fa fa-angle-{{ is_rtl() ? 'left' : 'right' }} ms-1"></i></a>
        </div>
        <div class="row g-3 g-md-4">
            @foreach ($featured->take(8) as $product)
                <div class="col-6 col-md-4 col-lg-3">@include('front.partials.product-card')</div>
            @endforeach
        </div>
    </section>

    @if ($onSale->isNotEmpty())
        <section class="bg-brand-soft py-5">
            <div class="container">
                <div class="section-title">
                    <div><h2>{{ __('On sale') }}</h2><p>{{ __('Limited-time prices on selected items') }}</p></div>
                </div>
                <div class="row g-3 g-md-4">
                    @foreach ($onSale->take(4) as $product)
                        <div class="col-6 col-md-4 col-lg-3">@include('front.partials.product-card')</div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
