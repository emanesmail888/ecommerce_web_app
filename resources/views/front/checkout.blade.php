@extends('front.master')
@section('title', __('Checkout'))

@section('content')
    <div class="page-head"><div class="container"><h1 class="h2 mb-0">{{ __('Checkout') }}</h1></div></div>

    <div class="container py-5">
        <form action="{{ route('makeCheckout') }}" method="POST" class="row g-4">
            @csrf
            <div class="col-lg-7">
                @include('front.partials.errors')

                <div class="card-soft p-4 mb-4">
                    <h5 class="mb-3"><span class="badge rounded-pill text-bg-dark me-2">1</span>{{ __('Shipping address') }}</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="fullName">{{ __('Full name') }}</label>
                            <input id="fullName" name="fullName" class="form-control" value="{{ old('fullName', $address?->fullName ?? auth()->user()->name) }}" required autocomplete="name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="country">{{ __('Country') }}</label>
                            <select id="country" name="country" class="form-select" required>
                                @foreach (['Egypt', 'Saudi Arabia', 'United Arab Emirates', 'Kuwait', 'Jordan', 'Other'] as $country)
                                    <option value="{{ $country }}" @selected(old('country', $address?->country ?? 'Egypt') === $country)>{{ __($country) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="state">{{ __('State / Governorate') }}</label>
                            <input id="state" name="state" class="form-control" value="{{ old('state', $address?->state) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="city">{{ __('City') }}</label>
                            <input id="city" name="city" class="form-control" value="{{ old('city', $address?->city) }}" required autocomplete="address-level2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="pinCode">{{ __('Postal code') }}</label>
                            <input id="pinCode" name="pinCode" class="form-control" value="{{ old('pinCode', $address?->pinCode) }}" required autocomplete="postal-code">
                        </div>
                    </div>
                </div>

                <div class="card-soft p-4">
                    <h5 class="mb-3"><span class="badge rounded-pill text-bg-dark me-2">2</span>{{ __('Payment method') }}</h5>
                    <div class="d-grid gap-2">
                        @foreach ($methods as $key => $method)
                            <input type="radio" class="btn-check" name="payment_type" id="pay-{{ $key }}" value="{{ $key }}" @checked(old('payment_type', $address?->payment_type ?? config('payment.default')) === $key)>
                            <label class="pay-option" for="pay-{{ $key }}">
                                <i class="fa {{ $method['icon'] }} fa-lg text-brand"></i>
                                <span class="fw-medium">{{ $method['label'] }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-soft p-4 summary">
                    <h5 class="mb-3">{{ __('Your order') }}</h5>
                    @foreach ($cartItems as $item)
                        <div class="d-flex gap-3 align-items-center mb-3">
                            <img src="{{ product_image($item->options->img, 'thumb') }}" alt="" style="width:52px;height:64px;object-fit:cover;border-radius:8px" loading="lazy">
                            <div class="flex-grow-1 small">
                                <div class="fw-medium">{{ \App\Services\CartService::lineName($item) }}</div>
                                <div class="text-muted">{{ $item->qty }} × {{ money($item->price) }}@if ($item->options->size) · {{ $item->options->size }}@endif</div>
                            </div>
                            <div class="small fw-semibold">{{ money($item->subtotal) }}</div>
                        </div>
                    @endforeach
                    <div class="row-line"><span class="text-muted">{{ __('Subtotal') }}</span><span>{{ money($subtotal) }}</span></div>
                    <div class="row-line"><span class="text-muted">{{ __('Tax') }}</span><span>{{ money($tax) }}</span></div>
                    <div class="row-line total"><span>{{ __('Total') }}</span><span>{{ money($total) }}</span></div>
                    <button type="submit" class="btn btn-brand w-100 btn-lg mt-3"><i class="fa fa-lock me-2"></i>{{ __('Place order') }}</button>
                    <p class="small text-muted text-center mt-2 mb-0">{{ __('PayPal orders are confirmed after you approve the payment on PayPal.') }}</p>
                </div>
            </div>
        </form>
    </div>
@endsection
