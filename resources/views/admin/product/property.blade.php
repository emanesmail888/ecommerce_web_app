@extends('admin.layouts.master')
@section('title', $property ? __('Edit variant') : __('Add variant'))

@section('content')
    <h1 class="mb-1">{{ $property ? __('Edit variant') : __('Add variant') }}</h1>
    <p class="text-muted mb-4">{{ $product->display_name }}</p>

    <form action="{{ $property ? route('updateProperty', $property->id) : route('sumbitProperty', $product->id) }}" method="POST" class="panel" style="max-width:560px">
        @csrf
        @if ($property) @method('PUT') @endif
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <div class="panel-body d-grid gap-3">
            <div>
                <label class="form-label">{{ __('Size') }}</label>
                <input name="size" class="form-control" list="sizes" value="{{ old('size', $property?->size) }}" required>
                <datalist id="sizes">@foreach (['XS', 'S', 'M', 'L', 'XL', 'XXL'] as $s)<option value="{{ $s }}">@endforeach</datalist>
            </div>
            <div>
                <label class="form-label">{{ __('Color') }}</label>
                {{-- <select name="color" class="form-select" required>
                    @if ($property && ! in_array($property->color, ['black', 'white', 'red', 'blue', 'green', 'olive', 'orange', 'yellow', 'pink', 'purple', 'grey', 'brown', 'cyan', 'silver', 'rose'], true))
                        <option value="{{ $property->color }}" selected>{{ $property->color }}</option>
                    @endif
                    @foreach (['black', 'white', 'red', 'blue', 'green', 'olive', 'orange', 'yellow', 'pink', 'purple', 'grey', 'brown', 'cyan', 'silver', 'rose'] as $color)
                        <option value="{{ $color }}" @selected(old('color', $property?->color) === $color)>{{ __(ucfirst($color)) }}</option>
                    @endforeach
                </select> --}}
                <select name="color" class="form-select" required>
                    @foreach (config('colors') as $name => $hex)
                        <option value="{{ $name }}" @selected(old('color', $property?->color) === $name) style="background-color: {{ $hex }}; color: {{ $hex === '#000000' ? '#ffffff' : '#000000' }};">
                                {{ __(ucfirst($name)) }} ({{ $hex }})

                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">{{ __('Price') }}</label>
                <input type="number" min="0" name="product_price" class="form-control" value="{{ old('product_price', $property?->product_price ?? $product->final_price) }}" required>
            </div>
        </div>
        <div class="panel-head border-top border-bottom-0 justify-content-between">
            <a href="{{ route('product.edit', $product->id) }}" class="btn btn-light">{{ __('Cancel') }}</a>
            <button class="btn btn-brand">{{ __('Save') }}</button>
        </div>
    </form>
@endsection
