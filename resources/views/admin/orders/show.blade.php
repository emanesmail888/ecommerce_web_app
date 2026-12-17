@extends('admin.layouts.master')
@section('title', __('Order #:id', ['id' => $order->id]))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="mb-0">{{ __('Order #:id', ['id' => $order->id]) }}</h1>
            <span class="text-muted small">{{ $order->created_at->translatedFormat('d M Y H:i') }}</span>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-light">{{ __('Back') }}</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead><tr><th></th><th>{{ __('Product') }}</th><th>{{ __('Variant') }}</th><th>{{ __('Qty') }}</th><th>{{ __('Price') }}</th><th>{{ __('Total') }}</th></tr></thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td><img src="{{ product_image($item->product?->image, 'thumb') }}" class="thumb" alt=""></td>
                                    <td>{{ $item->product?->display_name ?? __('Deleted product') }}<div class="small text-muted">{{ $item->product?->pro_code }}</div></td>
                                    <td class="small">{{ $item->size ?? '—' }} @if ($item->color)/ {{ __(ucfirst($item->color)) }}@endif</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>{{ money($item->price) }}</td>
                                    <td>{{ money($item->total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="panel-body border-top">
                    <div class="summary ms-auto" style="max-width:300px; position:static">
                        <div class="row-line"><span class="text-muted">{{ __('Subtotal') }}</span><span>{{ money($order->subtotal) }}</span></div>
                        <div class="row-line"><span class="text-muted">{{ __('Tax') }}</span><span>{{ money($order->tax) }}</span></div>
                        <div class="row-line total"><span>{{ __('Total') }}</span><span>{{ money($order->total) }}</span></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 d-grid gap-4 align-content-start">
            <div class="panel">
                <div class="panel-head"><strong>{{ __('Status') }}</strong><span class="badge text-bg-{{ $order->status->badge() }}">{{ $order->status->label() }}</span></div>
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="panel-body d-flex gap-2">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($order->status === $status)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-brand">{{ __('Update') }}</button>
                </form>
            </div>
            <div class="panel">
                <div class="panel-head"><strong>{{ __('Payment') }}</strong><span class="badge text-bg-{{ $order->payment_status->badge() }}">{{ $order->payment_status->label() }}</span></div>
                <div class="panel-body small d-grid gap-1">
                    <div>{{ __('Method') }}: <strong>{{ $order->payment_label }}</strong></div>
                    @if ($order->transaction_id)<div>{{ __('Transaction') }}: <code>{{ $order->transaction_id }}</code></div>@endif
                    @if ($order->paid_at)<div>{{ __('Paid at') }}: {{ $order->paid_at->translatedFormat('d M Y H:i') }}</div>@endif
                </div>
            </div>
            <div class="panel">
                <div class="panel-head"><strong>{{ __('Customer') }}</strong></div>
                <div class="panel-body small d-grid gap-1">
                    <div class="fw-semibold">{{ $order->user?->name }}</div>
                    <div>{{ $order->user?->email }}</div>
                    @if ($address = $order->user?->address)
                        <hr class="my-2">
                        <div>{{ $address->fullName }}</div>
                        <div>{{ $address->city }}, {{ $address->state }}, {{ $address->country }} {{ $address->pinCode }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
