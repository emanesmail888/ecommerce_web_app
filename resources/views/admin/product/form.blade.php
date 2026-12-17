@extends('admin.layouts.master')
@section('title', $product ? __('Edit product') : __('Add product'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="mb-0">{{ $product ? __('Edit product') : __('Add product') }}</h1>
        <a href="{{ route('product.index') }}" class="btn btn-light"><i class="fa fa-angle-{{ is_rtl() ? 'right' : 'left' }} me-1"></i>{{ __('Back') }}</a>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <form action="{{ $product ? route('product.update', $product->id) : route('product.store') }}" method="POST" enctype="multipart/form-data" class="panel">
                @csrf
                @if ($product) @method('PUT') @endif
                <div class="panel-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name (English)') }} *</label>
                        <input name="pro_name" class="form-control" value="{{ old('pro_name', $product?->pro_name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Name (Arabic)') }}</label>
                        <input name="pro_name_ar" class="form-control" dir="rtl" value="{{ old('pro_name_ar', $product?->pro_name_ar) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Description (English)') }} *</label>
                        <textarea name="pro_info" rows="4" class="form-control" required>{{ old('pro_info', $product?->pro_info) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Description (Arabic)') }}</label>
                        <textarea name="pro_info_ar" rows="4" class="form-control" dir="rtl">{{ old('pro_info_ar', $product?->pro_info_ar) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Category') }} *</label>
                        <select name="category_id" class="form-select" data-category-select required>
                            <option value="">{{ __('Select…') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->display_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Sub-category') }} *</label>
                        <select name="sub_category_id" class="form-select" data-subcategory-select required>
                            <option value="">{{ __('Select…') }}</option>
                            @foreach ($subCategories as $sub)
                                <option value="{{ $sub->id }}" data-category="{{ $sub->category_id }}" @selected(old('sub_category_id', $product?->sub_category_id) == $sub->id)>{{ $sub->display_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('Code') }} *</label>
                        <input name="pro_code" class="form-control" value="{{ old('pro_code', $product?->pro_code) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('Price') }} *</label>
                        <input type="number" min="0" name="pro_price" class="form-control" value="{{ old('pro_price', $product?->pro_price) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('Sale price') }}</label>
                        <input type="number" min="0" name="spl_price" class="form-control" value="{{ old('spl_price', $product?->spl_price) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('Stock') }} *</label>
                        <input type="number" min="0" name="stock" class="form-control" value="{{ old('stock', $product?->stock) }}" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">{{ __('Image') }} {{ $product ? '' : '*' }}</label>
                        <input type="file" name="image" class="form-control" accept="image/*" {{ $product ? '' : 'required' }}
                               onchange="if (this.files[0]) { const p = document.getElementById('img-preview'); p.src = URL.createObjectURL(this.files[0]); p.hidden = false; }">
                        <div class="form-text">{{ __('Uploaded images are converted to WebP and resized automatically.') }}</div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <img id="img-preview" src="{{ $product ? product_image($product->image, 'thumb') : '' }}" class="thumb" style="width:72px;height:90px" alt="" @if (! $product) hidden @endif>
                    </div>
                    <div class="col-12">
                        <label class="form-label">{{ __('Gallery images') }}</label>
                        <input type="file" name="images[]" class="form-control" accept="image/*" multiple id="gallery-input">
                        <div class="form-text">{{ __('You can select several images at once (up to 10). They are added after the existing photos.') }}</div>
                        <div class="d-flex flex-wrap gap-2 mt-2" id="gallery-preview"></div>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input type="hidden" name="new_arrival" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="new_arrival" name="new_arrival" value="1" @checked(old('new_arrival', $product?->new_arrival))>
                            <label class="form-check-label" for="new_arrival">{{ __('Show in "New arrivals"') }}</label>
                        </div>
                    </div>
                </div>
                <div class="panel-head border-top border-bottom-0 justify-content-end">
                    <button class="btn btn-brand px-4">{{ $product ? __('Save changes') : __('Create product') }}</button>
                </div>
            </form>
        </div>

        @if ($product)
            <div class="col-xl-4 d-grid gap-4 align-content-start">
                <div class="panel">
                    <div class="panel-head">
                        <strong>{{ __('Photos') }}</strong>
                        <span class="small text-muted">{{ count($product->gallery) }}</span>
                    </div>
                    <div class="panel-body">
                        <div class="row g-2">
                            @if ($product->image)
                                <div class="col-4">
                                    <div class="admin-photo is-main">
                                        <img src="{{ product_image($product->image, 'thumb') }}" alt="">
                                        <span class="badge text-bg-dark">{{ __('Main image') }}</span>
                                    </div>
                                </div>
                            @endif
                            @foreach ($product->images as $photo)
                                <div class="col-4">
                                    <div class="admin-photo">
                                        <img src="{{ product_image($photo->image, 'thumb') }}" alt="" loading="lazy">
                                        <div class="actions">
                                            <form action="{{ route('product.images.main', $photo->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-sm btn-light" title="{{ __('Make main image') }}"><i class="fa fa-star"></i></button>
                                            </form>
                                            <form action="{{ route('product.images.destroy', $photo->id) }}" method="POST" data-confirm="{{ __('Delete this image?') }}">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-light text-danger" title="{{ __('Delete') }}"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if ($product->images->isEmpty())
                            <p class="small text-muted mb-0 mt-2">{{ __('No gallery photos yet. Add them with "Gallery images" in the form.') }}</p>
                        @endif
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-head">
                        <strong>{{ __('Sizes & colors') }}</strong>
                        <a href="{{ route('addProperty', $product->id) }}" class="btn btn-sm btn-brand"><i class="fa fa-plus"></i> {{ __('Add') }}</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle small">
                            <thead><tr><th>{{ __('Size') }}</th><th>{{ __('Color') }}</th><th>{{ __('Price') }}</th><th></th></tr></thead>
                            <tbody>
                                @forelse ($product->properties as $property)
                                    <tr>
                                        <td>{{ $property->size }}</td>
                                        <td><span class="color-dot align-middle me-1" style="width:14px;height:14px;background:{{ $property->color }}"></span>{{ __(ucfirst($property->color)) }}</td>
                                        <td>{{ $property->product_price }}</td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('editProperty', $property->id) }}" class="btn btn-sm btn-light"><i class="fa fa-pencil"></i></a>
                                            <form action="{{ route('deleteProperty', $property->id) }}" method="POST" class="d-inline" data-confirm="{{ __('Delete this variant?') }}">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-light text-danger"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-muted text-center py-4">{{ __('No variants yet') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
document.getElementById('gallery-input')?.addEventListener('change', (e) => {
    const box = document.getElementById('gallery-preview');
    box.innerHTML = '';
    [...e.target.files].slice(0, 10).forEach((file) => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.className = 'thumb';
        img.style.cssText = 'width:72px;height:96px';
        box.appendChild(img);
    });
});
</script>
@endpush
