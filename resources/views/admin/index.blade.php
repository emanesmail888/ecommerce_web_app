@extends('admin.layouts.master')
@section('title', __('Dashboard'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="mb-0">{{ __('Dashboard') }}</h1>
            <p class="text-muted mb-0">{{ __('Welcome back, :name', ['name' => auth()->user()->name]) }}</p>
        </div>
        <a href="{{ route('product.create') }}" class="btn btn-brand"><i class="fa fa-plus me-1"></i>{{ __('Add product') }}</a>
    </div>

    <div class="row g-3 mb-4">
        @php
            $kpis = [
                ['label' => __('Revenue (paid)'), 'value' => money($stats['revenue']), 'icon' => 'fa-money', 'class' => 'text-bg-success'],
                ['label' => __('Orders'), 'value' => $stats['orders'], 'icon' => 'fa-shopping-bag', 'class' => 'text-bg-primary', 'url' => route('admin.orders.index')],
                ['label' => __('Pending orders'), 'value' => $stats['pending_orders'], 'icon' => 'fa-clock-o', 'class' => 'text-bg-warning', 'url' => route('admin.orders.index', ['status' => 'pending'])],
                ['label' => __('Unread chats'), 'value' => $unreadChats, 'icon' => 'fa-comments', 'class' => 'text-bg-info', 'url' => route('admin.chat.index', ['status' => 'unread'])],
                ['label' => __('Products'), 'value' => $stats['products'], 'icon' => 'fa-cubes', 'class' => 'text-bg-dark', 'url' => route('product.index')],
                ['label' => __('Low stock'), 'value' => $stats['low_stock'], 'icon' => 'fa-exclamation-triangle', 'class' => 'text-bg-danger'],
                ['label' => __('Customers'), 'value' => $stats['customers'], 'icon' => 'fa-users', 'class' => 'text-bg-secondary'],
                ['label' => __('Contact messages'), 'value' => $stats['messages'], 'icon' => 'fa-envelope', 'class' => 'text-bg-light', 'url' => route('admin.contacts.index')],
            ];
        @endphp
        @foreach ($kpis as $kpi)
            <div class="col-sm-6 col-xl-3">
                <a href="{{ $kpi['url'] ?? '#' }}" class="kpi text-dark">
                    <span class="icon {{ $kpi['class'] }}"><i class="fa {{ $kpi['icon'] }}"></i></span>
                    <span><span class="d-block small text-muted">{{ $kpi['label'] }}</span><span class="num">{{ $kpi['value'] }}</span></span>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel h-100">
                <div class="panel-head"><strong>{{ __('Latest orders') }}</strong><a href="{{ route('admin.orders.index') }}" class="small">{{ __('View all') }}</a></div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead><tr><th>#</th><th>{{ __('Customer') }}</th><th>{{ __('Total') }}</th><th>{{ __('Payment') }}</th><th>{{ __('Status') }}</th><th></th></tr></thead>
                        <tbody>
                            @forelse ($latestOrders as $order)
                                <tr>
                                    <td>{{ $order->id }}</td>
                                    <td>{{ $order->user?->name }}</td>
                                    <td>{{ money($order->total) }}</td>
                                    <td><span class="badge text-bg-{{ $order->payment_status->badge() }}">{{ $order->payment_label }}</span></td>
                                    <td><span class="badge text-bg-{{ $order->status->badge() }}">{{ $order->status->label() }}</span></td>
                                    <td class="text-end"><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-light">{{ __('Open') }}</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('No orders yet') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="panel h-100">
                <div class="panel-head"><strong>{{ __('Low stock') }}</strong></div>
                <div class="panel-body d-grid gap-3">
                    @forelse ($lowStock as $product)
                        <a href="{{ route('product.edit', $product->id) }}" class="d-flex gap-3 align-items-center text-dark">
                            <img src="{{ product_image($product->image, 'thumb') }}" class="thumb" alt="">
                            <span class="flex-grow-1 small fw-medium">{{ $product->display_name }}</span>
                            <span class="badge rounded-pill {{ $product->stock ? 'text-bg-warning' : 'text-bg-danger' }}">{{ $product->stock }}</span>
                        </a>
                    @empty
                        <p class="text-muted small mb-0">{{ __('All products are well stocked.') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
