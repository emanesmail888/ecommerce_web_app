@extends('front.master')
@section('title', __('Thank you'))

@section('content')
    <div class="container py-5">
        <div class="empty-state card-soft mx-auto" style="max-width:640px">
            <i class="fa fa-check"></i>
            <h2 class="h3">{{ __('Thank you for your order!') }}</h2>
            @if ($orderId)
                <p class="text-muted">{{ __('Your order #:id has been received and will arrive soon.', ['id' => $orderId]) }}</p>
            @endif
            <div class="d-flex justify-content-center gap-2 mt-3">
                <a href="{{ route('profile.orders') }}" class="btn btn-brand">{{ __('View my orders') }}</a>
                <a href="{{ route('shop') }}" class="btn btn-outline-brand">{{ __('Continue shopping') }}</a>
            </div>
        </div>
    </div>
@endsection
