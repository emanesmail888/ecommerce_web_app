@extends('admin.layouts.master')
@section('title', __('Orders'))

@section('content')
    <h1 class="mb-4">{{ __('Orders') }}</h1>

    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm {{ request('status') ? 'btn-light' : 'btn-ink' }}">{{ __('All') }}</a>
        @foreach ($statuses as $status)
            <a href="{{ route('admin.orders.index', ['status' => $status->value]) }}" class="btn btn-sm {{ request('status') === $status->value ? 'btn-ink' : 'btn-light' }}">{{ $status->label() }}</a>
        @endforeach
    </div>

    <div class="panel">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead><tr><th>#</th><th>{{ __('Date') }}</th><th>{{ __('Customer') }}</th><th>{{ __('Items') }}</th><th>{{ __('Total') }}</th><th>{{ __('Payment') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->id }}</td>
                            <td class="small">{{ $order->created_at->translatedFormat('d M Y H:i') }}</td>
                            <td>{{ $order->user?->name }}<div class="small text-muted">{{ $order->user?->email }}</div></td>
                            <td>{{ $order->items_count }}</td>
                            <td>{{ money($order->total) }}</td>
                            <td><span class="badge text-bg-{{ $order->payment_status->badge() }}">{{ $order->payment_label }} · {{ $order->payment_status->label() }}</span></td>
                            <td><span class="badge text-bg-{{ $order->status->badge() }}">{{ $order->status->label() }}</span></td>
                            <td class="text-end"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-light">{{ __('Open') }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-5">{{ __('No orders yet') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
@endsection
