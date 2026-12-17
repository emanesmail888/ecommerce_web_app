@extends('front.master')
@section('title', $title)

@section('content')
    <div class="page-head">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('index') }}">{{ __('Home') }}</a></li>
                    @if ($currentCategory)
                        <li class="breadcrumb-item"><a href="{{ route('showProducts', $currentCategory->id) }}">{{ $currentCategory->display_name }}</a></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $currentSub?->display_name ?? $title }}</li>
                </ol>
            </nav>
            <h1 class="h2 mt-2 mb-0">{{ $title }}</h1>
        </div>
    </div>

    <div class="container py-4 py-lg-5">
        <div class="row g-4">
            <aside class="col-lg-3">
                <form id="filter-form" action="{{ url()->current() }}" method="GET" class="d-grid gap-3" data-no-loading>
                    @if (request('query'))<input type="hidden" name="query" value="{{ request('query') }}">@endif

                    <div class="filter-card">
                        <h6>{{ __('Sort by') }}</h6>
                        <select name="sort" class="form-select">
                            @foreach ($sorts as $sort)
                                <option value="{{ $sort }}" @selected(request('sort', 'newest') === $sort)>{{ __('sort.'.$sort) }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if ($bounds['max'] > $bounds['min'])
                        @php
                            $min = (int) request('min', $bounds['min']);
                            $max = (int) request('max', $bounds['max']);
                        @endphp
                        <div class="filter-card">
                            <h6>{{ __('Price') }}</h6>
                            <div class="range-slider">
                                <div class="track"></div><div class="fill"></div>
                                <input type="range" min="{{ $bounds['min'] }}" max="{{ $bounds['max'] }}" step="10" value="{{ $min }}" aria-label="{{ __('Minimum price') }}">
                                <input type="range" min="{{ $bounds['min'] }}" max="{{ $bounds['max'] }}" step="10" value="{{ $max }}" aria-label="{{ __('Maximum price') }}">
                            </div>
                            <input type="hidden" name="min" value="{{ $min }}">
                            <input type="hidden" name="max" value="{{ $max }}">
                            <div class="small text-muted mt-2" data-range-label>{{ money($min) }} – {{ money($max) }}</div>
                        </div>
                    @endif

                    <div class="filter-card">
                        <h6>{{ __('Categories') }}</h6>
                        <div class="list">
                            <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'active' : '' }}">{{ __('All products') }}</a>
                            @foreach ($categories as $cat)
                                <a href="{{ route('showProducts', $cat->id) }}" class="{{ $currentCategory?->id === $cat->id ? 'active' : '' }}">
                                    {{ $cat->display_name }} <span class="text-muted small">{{ $cat->products_count }}</span>
                                </a>
                                @if ($currentCategory?->id === $cat->id && $cat->subCategories->isNotEmpty())
                                    <div class="sub">
                                        @foreach ($cat->subCategories as $sub)
                                            <a href="{{ route('filter', $sub->id) }}" class="{{ $currentSub?->id === $sub->id ? 'active' : '' }}">{{ $sub->display_name }}</a>
                                        @endforeach
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </form>
            </aside>

            <div class="col-lg-9">
                <div id="product-grid" aria-live="polite">
                    @include('front.partials.product-grid')
                </div>
            </div>
        </div>
    </div>
@endsection
