@extends('admin.layouts.master')
@section('title', __('Categories'))

@php
    $isSub = $editing instanceof \App\Models\SubCategory;
@endphp

@section('content')
    <h1 class="mb-4">{{ __('Categories') }}</h1>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead><tr><th>{{ __('Category') }}</th><th>{{ __('Sub-categories') }}</th><th>{{ __('Products') }}</th><th class="text-end">{{ __('Actions') }}</th></tr></thead>
                        <tbody>
                            @foreach ($categories as $category)
                                <tr>
                                    <td>
                                        <div class="fw-medium">{{ $category->name }}</div>
                                        @if ($category->name_ar)<div class="small text-muted" dir="rtl">{{ $category->name_ar }}</div>@endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($category->subCategories as $sub)
                                                <span class="badge rounded-pill text-bg-light border d-inline-flex align-items-center gap-1">
                                                    <a href="{{ route('category.edit', [$sub->id, 'type' => 'sub']) }}" class="text-dark">{{ $sub->display_name }}</a>
                                                    <form action="{{ route('category.destroy', [$sub->id, 'type' => 'sub']) }}" method="POST" class="d-inline" data-confirm="{{ __('Delete this sub-category and its products?') }}">
                                                        @csrf @method('DELETE')
                                                        <button class="btn btn-link p-0 text-danger" style="font-size:.7rem" aria-label="{{ __('Delete') }}"><i class="fa fa-times"></i></button>
                                                    </form>
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td>{{ $category->products_count }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('category.edit', $category->id) }}" class="btn btn-sm btn-light"><i class="fa fa-pencil"></i></a>
                                        <form action="{{ route('category.destroy', $category->id) }}" method="POST" class="d-inline" data-confirm="{{ __('Delete this category and ALL its products?') }}">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-light text-danger"><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="panel">
                <div class="panel-head">
                    <strong>{{ $editing ? __('Edit') : __('Add category') }}</strong>
                    @if ($editing)<a href="{{ route('category.index') }}" class="small">{{ __('Cancel') }}</a>@endif
                </div>
                <form action="{{ $editing ? route('category.update', array_filter([$editing->id, 'type' => $isSub ? 'sub' : null])) : route('category.store') }}" method="POST" class="panel-body d-grid gap-3">
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <div>
                        <label class="form-label">{{ __('Name (English)') }}</label>
                        <input name="name" class="form-control" value="{{ old('name', $editing?->name) }}" required>
                    </div>
                    <div>
                        <label class="form-label">{{ __('Name (Arabic)') }}</label>
                        <input name="name_ar" class="form-control" dir="rtl" value="{{ old('name_ar', $editing?->name_ar) }}">
                    </div>
                    @if (! $editing || $isSub)
                        <div>
                            <label class="form-label">{{ __('Parent category') }}</label>
                            <select name="category_id" class="form-select" @if ($isSub) required @endif>
                                @unless ($isSub)<option value="">{{ __('— None (top-level category) —') }}</option>@endunless
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $isSub ? $editing->category_id : null) == $category->id)>{{ $category->display_name }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">{{ __('Choose a parent to create a sub-category.') }}</div>
                        </div>
                    @endif
                    <button class="btn btn-brand">{{ $editing ? __('Save changes') : __('Add') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
