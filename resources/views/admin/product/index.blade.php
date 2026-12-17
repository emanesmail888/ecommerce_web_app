@extends('admin.layouts.master')
@section('title', __('Products'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="mb-0">{{ __('Products') }}</h1>
        <a href="{{ route('product.create') }}" class="btn btn-brand"><i class="fa fa-plus me-1"></i>{{ __('Add product') }}</a>
    </div>

    <div class="panel">
        <div class="panel-head">
            <form class="d-flex flex-wrap gap-2" method="GET">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width:220px" placeholder="{{ __('Name or code') }}">
                <select name="category" class="form-select form-select-sm" style="width:180px" onchange="this.form.submit()">
                    <option value="">{{ __('All categories') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->display_name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-ink">{{ __('Filter') }}</button>
            </form>
            <span class="small text-muted">{{ trans_choice(':count product|:count products', $products->total()) }}</span>
        </div>
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th></th><th>{{ __('Product') }}</th><th>{{ __('Category') }}</th><th>{{ __('Price') }}</th>
                        <th>{{ __('Sale price') }}</th><th>{{ __('Stock') }}</th><th class="text-end">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><img src="{{ product_image($product->image, 'thumb') }}" class="thumb" alt="" loading="lazy"></td>
                            <td>
                                <div class="fw-medium">{{ $product->display_name }}</div>
                                <small class="text-muted">#{{ $product->id }} · {{ $product->pro_code }}</small>
                                @if ($product->new_arrival)<span class="badge text-bg-dark ms-1">{{ __('New') }}</span>@endif
                            </td>
                            <td class="small">{{ $product->category?->display_name }}<br><span class="text-muted">{{ $product->subCategory?->display_name }}</span></td>
                            <td>{{ money($product->pro_price) }}</td>
                            <td>
                                <form action="{{ route('addSale', $product->id) }}" method="POST" class="d-flex gap-1" data-sale data-no-loading>
                                    @csrf @method('PATCH')
                                    <input type="number" name="spl_price" value="{{ $product->spl_price }}" min="0" class="form-control form-control-sm" style="width:100px" placeholder="—">
                                    <button class="btn btn-sm btn-light" title="{{ __('Save') }}"><i class="fa fa-check"></i></button>
                                </form>
                            </td>
                            <td><span class="badge rounded-pill {{ $product->stock > 3 ? 'text-bg-success' : ($product->stock ? 'text-bg-warning' : 'text-bg-danger') }}">{{ $product->stock }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('product_details', $product->id) }}" target="_blank" class="btn btn-sm btn-light" title="{{ __('View') }}"><i class="fa fa-eye"></i></a>
                                <a href="{{ route('product.edit', $product->id) }}" class="btn btn-sm btn-light" title="{{ __('Edit') }}"><i class="fa fa-pencil"></i></a>
                                <form action="{{ route('product.destroy', $product->id) }}" method="POST" class="d-inline" data-confirm="{{ __('Delete this product? This cannot be undone.') }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="{{ __('Delete') }}"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-5">{{ __('No products found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
@endsection
