{{-- Product card. Uses the 400px WebP thumbnail + native lazy loading. --}}
<div class="product-card">
    {{-- media-wrap is the positioning box for the image AND the quick add-to-cart button --}}
    <div class="media-wrap">
    <a href="{{ route('product_details', $product->id) }}" class="media {{ $product->relationLoaded('hoverImage') && $product->hoverImage ? 'has-hover' : '' }}">
        <img src="{{ product_image($product->image, 'thumb') }}" alt="{{ $product->display_name }}"
             class="lazy" loading="{{ ($eager ?? false) ? 'eager' : 'lazy' }}" decoding="async" width="400" height="533">
        @if ($product->relationLoaded('hoverImage') && $product->hoverImage)
            {{-- second photo fades in on hover --}}
            <img src="{{ product_image($product->hoverImage->image, 'thumb') }}" alt="" class="img-hover" loading="lazy" decoding="async" aria-hidden="true">
        @endif
        <span class="badges">
            @if ($product->on_sale)<span class="badge-sale">-{{ $product->discount_percent }}%</span>@endif
            @if ($product->new_arrival)<span class="badge-new">{{ __('New') }}</span>@endif
            @if ($product->stock < 1)<span class="badge-out">{{ __('Sold out') }}</span>@endif
        </span>
    </a>
    @if ($product->stock > 0)
        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="quick" data-ajax-cart>
            @csrf
            <button type="submit" class="btn btn-ink btn-sm w-100"><i class="fa fa-shopping-bag me-1"></i> {{ __('Add to cart') }}</button>
        </form>
    @endif
    </div>
    <div class="body">
        <a href="{{ route('product_details', $product->id) }}" class="title">{{ $product->display_name }}</a>
        <div class="price {{ $product->on_sale ? 'on-sale' : '' }} mt-auto">
            <span class="now">{{ money($product->final_price) }}</span>
            @if ($product->on_sale)<span class="old">{{ money($product->pro_price) }}</span>@endif
        </div>
    </div>
</div>
