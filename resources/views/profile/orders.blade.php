@extends('profile.layout')
@section('title', __('My orders'))
@section('account-title', __('My orders'))

@section('account')
    @forelse ($orders as $order)
        <div class="card-soft p-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                <div>
                    <div class="fw-semibold">{{ __('Order #:id', ['id' => $order->id]) }}</div>
                    <div class="small text-muted">{{ $order->created_at->translatedFormat('d M Y, H:i') }} · {{ $order->payment_label }}</div>
                </div>
                <div class="d-flex gap-2 align-items-start">
                    <span class="badge rounded-pill text-bg-{{ $order->status->badge() }}">{{ $order->status->label() }}</span>
                    <span class="badge rounded-pill text-bg-{{ $order->payment_status->badge() }}">{{ $order->payment_status->label() }}</span>
                </div>
            </div>
            @foreach ($order->items as $item)
                <div class="d-flex gap-3 align-items-center py-2 border-top">
                    <img src="{{ product_image($item->product?->image, 'thumb') }}" alt="" style="width:48px;height:60px;object-fit:cover;border-radius:8px" loading="lazy">
                    <div class="flex-grow-1 small">
                        <div class="fw-medium">{{ $item->product?->display_name ?? __('Deleted product') }}</div>
                        <div class="text-muted">{{ $item->qty }} × {{ money($item->price) }}@if ($item->size) · {{ $item->size }}@endif @if ($item->color) · {{ __(ucfirst($item->color)) }}@endif</div>
                    </div>
                    <div class="small fw-semibold">{{ money($item->total) }}</div>
                </div>
            @endforeach
            <div class="d-flex justify-content-end gap-4 border-top pt-3 mt-1 fw-semibold">
                <span>{{ __('Total') }}</span><span>{{ money($order->total) }}</span>
            </div>
        </div>
    @empty
        <div class="empty-state card-soft">
            <i class="fa fa-list-alt"></i>
            <h5>{{ __('No orders yet') }}</h5>
            <a href="{{ route('shop') }}" class="btn btn-brand mt-2">{{ __('Start shopping') }}</a>
        </div>
    @endforelse
    {{ $orders->links() }}
@endsection
