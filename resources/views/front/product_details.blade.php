@extends('front.master')
@section('title', $product->display_name)
@section('description', \Illuminate\Support\Str::limit($product->display_info, 155))

@push('styles')
    <link rel="preload" as="image" href="{{ product_image($product->image) }}" fetchpriority="high">
@endpush

@section('content')
    <div class="container py-4">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('index') }}">{{ __('Home') }}</a></li>
                @if ($product->category)
                    <li class="breadcrumb-item"><a href="{{ route('showProducts', $product->category_id) }}">{{ $product->category->display_name }}</a></li>
                @endif
                @if ($product->subCategory)
                    <li class="breadcrumb-item"><a href="{{ route('filter', $product->sub_category_id) }}">{{ $product->subCategory->display_name }}</a></li>
                @endif
                <li class="breadcrumb-item active" aria-current="page">{{ $product->display_name }}</li>
            </ol>
        </nav>

        <div class="row g-4 g-lg-5">
            <div class="col-md-6">
                @php $gallery = $product->gallery; @endphp
                <div class="gallery {{ count($gallery) > 1 ? 'has-thumbs' : '' }}" id="gallery">
                    @if (count($gallery) > 1)
                        <div class="gallery-thumbs" role="tablist" aria-label="{{ __('Product photos') }}">
                            @foreach ($gallery as $i => $file)
                                <button type="button" class="gallery-thumb {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}"
                                        data-full="{{ product_image($file) }}" aria-label="{{ __('Image :n', ['n' => $i + 1]) }}">
                                    <img src="{{ product_image($file, 'thumb') }}" alt="" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="gallery-main" title="{{ __('Click to zoom') }}">
                        <img src="{{ product_image($gallery[0] ?? null) }}" alt="{{ $product->display_name }}" fetchpriority="high" id="gallery-image">
                        @if (count($gallery) > 1)
                            <button type="button" class="gallery-nav prev" data-step="-1" aria-label="{{ __('Previous image') }}"><i class="fa fa-angle-{{ is_rtl() ? 'right' : 'left' }}"></i></button>
                            <button type="button" class="gallery-nav next" data-step="1" aria-label="{{ __('Next image') }}"><i class="fa fa-angle-{{ is_rtl() ? 'left' : 'right' }}"></i></button>
                            <span class="gallery-count"><span id="gallery-current">1</span> / {{ count($gallery) }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="d-flex gap-2 mb-2">
                    @if ($product->new_arrival)<span class="badge-new">{{ __('New') }}</span>@endif
                    @if ($product->on_sale)<span class="badge-sale">-{{ $product->discount_percent }}%</span>@endif
                </div>
                <h1 class="h2">{{ $product->display_name }}</h1>

                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="stars">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="fa {{ $averageRating >= $i ? 'fa-star' : ($averageRating >= $i - 0.5 ? 'fa-star-half-o' : 'fa-star-o') }}"></i>
                        @endfor
                    </span>
                    <a href="#reviews" class="small text-muted">{{ trans_choice(':count review|:count reviews', $reviewsCount) }}</a>
                </div>

                <div class="price fs-3 mb-3 {{ $product->on_sale ? 'on-sale' : '' }}">
                    <span class="now" id="price-label">{{ money($product->final_price) }}</span>
                    @if ($product->on_sale)<span class="old fs-6">{{ money($product->pro_price) }}</span>@endif
                </div>

                <p class="text-muted">{{ $product->display_info }}</p>

                @if ($product->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST" data-ajax-cart id="add-to-cart">
                        @csrf

                        @if ($variants->isNotEmpty())
                            <div class="mb-3">
                                <div class="form-label">{{ __('Size') }}</div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($variants->keys() as $size)
                                        <input type="radio" class="btn-check" name="size" id="size-{{ $loop->index }}" value="{{ $size }}">
                                        <label class="variant-chip" for="size-{{ $loop->index }}">{{ $size }}</label>
                                    @endforeach
                                </div>
                            </div>
                            <input type="hidden"  name="product" id="product" value="{{ $product->id }}">

                            <div class="mb-3" id="color-box" hidden>
                                <div class="form-label">{{ __('Color') }} <span class="text-muted small" id="color-name"></span></div>
                                <div class="d-flex flex-wrap gap-2" id="colors"></div>
                            </div>
                        @endif

                        <div class="d-flex flex-wrap align-items-center gap-3 my-4">
                            <div class="qty-input">
                                <button type="button" data-qty="-1" aria-label="{{ __('Decrease') }}"><i class="fa fa-minus"></i></button>
                                <input type="number" name="qty" value="1" min="1" max="{{ min(50, $product->stock) }}" aria-label="{{ __('Quantity') }}">
                                <button type="button" data-qty="1" aria-label="{{ __('Increase') }}"><i class="fa fa-plus"></i></button>
                            </div>
                            <button type="submit" class="btn btn-brand btn-lg flex-grow-1"><i class="fa fa-shopping-bag me-2"></i>{{ __('Add to cart') }}</button>
                        </div>
                    </form>
                    <p class="small {{ $product->stock <= 3 ? 'text-danger' : 'text-success' }}">
                        <i class="fa fa-check-circle me-1"></i>
                        {{ $product->stock <= 3 ? __('Only :count left – order soon', ['count' => $product->stock]) : __('In stock') }}
                    </p>
                @else
                    <div class="alert alert-secondary rounded-4">{{ __('This product is currently sold out.') }}</div>
                @endif

                <div class="d-flex flex-wrap gap-2 mt-3">
                    @auth
                        @if ($isWishlisted)
                            <form action="{{ route('removeFromWishlist', $product->id) }}" method="POST">@csrf @method('DELETE')
                                <button class="btn btn-outline-brand"><i class="fa fa-heart me-1"></i> {{ __('In your wishlist') }}</button>
                            </form>
                        @else
                            <form action="{{ route('addToWishList', $product->id) }}" method="POST">@csrf
                                <button class="btn btn-outline-brand"><i class="fa fa-heart-o me-1"></i> {{ __('Add to wishlist') }}</button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-brand"><i class="fa fa-heart-o me-1"></i> {{ __('Add to wishlist') }}</a>
                    @endauth
                </div>

                {{-- Ask the shop about this product --}}
                <div class="ask-card p-3 p-md-4 mt-4">
                    <div class="d-flex gap-3 align-items-start">
                        <i class="fa fa-comments fa-2x text-brand"></i>
                        <div class="flex-grow-1">
                            <div class="fw-semibold">{{ __('Have a question about this product?') }}</div>
                            <p class="small text-muted mb-2">{{ __('Ask about sizes, fabric or delivery – our team replies right here.') }}</p>
                            @auth
                                <form action="{{ route('chat.start', $product->id) }}" method="POST" class="d-flex gap-2">
                                    @csrf
                                    <input name="body" class="form-control" maxlength="2000" placeholder="{{ __('Type your question…') }}" required>
                                    <button class="btn btn-brand">{{ __('Ask') }}</button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-brand btn-sm">{{ __('Log in to ask') }}</a>
                            @endauth
                        </div>
                    </div>
                </div>

                <ul class="list-unstyled small text-muted mt-4 d-grid gap-1">
                    <li><strong class="text-dark">{{ __('Code') }}:</strong> {{ $product->pro_code }}</li>
                    @if ($product->category)<li><strong class="text-dark">{{ __('Category') }}:</strong> {{ $product->category->display_name }}</li>@endif
                </ul>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="mt-5">
            <ul class="nav nav-underline mb-4" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#reviews" type="button">{{ __('Reviews') }} ({{ $reviewsCount }})</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#details" type="button">{{ __('Details') }}</button></li>
            </ul>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="reviews">
                    <div class="row g-5">
                        <div class="col-lg-7">
                            @forelse ($reviews as $review)
                                <div class="review d-flex gap-3">
                                    <img src="{{ avatar_url($review->user?->avatar) }}" alt="" loading="lazy">
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <div class="fw-semibold">{{ $review->user?->name ?? __('Guest') }}</div>
                                                <span class="stars small">
                                                    @for ($i = 1; $i <= 5; $i++)<i class="fa {{ $review->rate >= $i ? 'fa-star' : 'fa-star-o' }}"></i>@endfor
                                                </span>
                                                <span class="text-muted small ms-2">{{ $review->created_at?->diffForHumans() }}</span>
                                            </div>
                                            @if (auth()->id() === $review->user_id)
                                                <form action="{{ route('review.destroy', $review->id) }}" method="POST" data-confirm="{{ __('Delete this review?') }}">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-link text-danger" aria-label="{{ __('Delete') }}"><i class="fa fa-trash"></i></button>
                                                </form>
                                            @endif
                                        </div>
                                        @if ($review->review)<p class="mb-0 mt-2">{{ $review->review }}</p>@endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">{{ __('No reviews yet. Be the first!') }}</p>
                            @endforelse
                            <div class="mt-3">{{ $reviews->fragment('reviews')->links() }}</div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card-soft p-4">
                                <h5 class="mb-3">{{ __('Write a review') }}</h5>
                                @auth
                                    <form action="{{ route('review.store', $product->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <div class="form-label">{{ __('Your rating') }}</div>
                                            <div class="rating-input">
                                                @for ($i = 5; $i >= 1; $i--)
                                                    <input type="radio" name="rate" id="rate-{{ $i }}" value="{{ $i }}" @checked(old('rate') == $i) required>
                                                    <label for="rate-{{ $i }}" title="{{ $i }}"><i class="fa fa-star"></i></label>
                                                @endfor
                                            </div>
                                            @error('rate')<div class="text-danger small">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="review-text" class="form-label">{{ __('Your review') }}</label>
                                            <textarea id="review-text" name="review" rows="4" class="form-control" maxlength="1000">{{ old('review') }}</textarea>
                                        </div>
                                        <button class="btn btn-brand w-100">{{ __('Submit review') }}</button>
                                    </form>
                                @else
                                    <p class="text-muted">{{ __('Please log in to write a review.') }}</p>
                                    <a href="{{ route('login') }}" class="btn btn-brand">{{ __('Login') }}</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="details">
                    <p>{{ $product->display_info }}</p>
                    @if ($variants->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead><tr><th>{{ __('Size') }}</th><th>{{ __('Colors & prices') }}</th></tr></thead>
                                <tbody>
                                    @foreach ($variants as $size => $items)
                                        <tr>
                                            <td class="fw-semibold">{{ $size }}</td>
                                            {{-- <td class="d-flex flex-wrap gap-3">
                                                @foreach ($items as $item)
                                                    <span class="d-inline-flex align-items-center gap-2">
                                                        <span class="color-dot" style="width:18px;height:18px;background: {{ $item->color }}"></span>
                                                        {{ __(ucfirst($item->color)) }} · {{ money($item->product_price) }}
                                                    </span>
                                                @endforeach
                                            </td> --}}
                                            <td class="d-flex flex-wrap gap-3">
                                                @php $colorsMap = config('colors', []); @endphp
                                                @foreach ($items as $item)
                                                    @php
                                                        $colorName = $item->color;
                                                        $colorHex  = $colorsMap[$colorName] ?? '#CCCCCC';
                                                    @endphp
                                                    <span class="d-inline-flex align-items-center gap-2">
                                                        <span class="color-dot"
                                                            style="display:inline-block;width:18px;height:18px;border-radius:50%;border:1px solid #ddd;background:{{ $colorHex }}"></span>
                                                        {{ __(ucfirst($colorName)) }} · {{ money($item->product_price) }}
                                                    </span>
                                                @endforeach
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="mt-5">
                <div class="section-title"><h2>{{ __('You may also like') }}</h2></div>
                <div class="row g-3 g-md-4">
                    @foreach ($related as $product)
                        <div class="col-6 col-md-3">@include('front.partials.product-card')</div>
                    @endforeach
                </div>
            </section>
        @endif

        @if ($recentlyViewed->isNotEmpty())
            <section class="mt-5">
                <div class="section-title"><h2>{{ __('Recently viewed') }}</h2></div>
                <div class="row g-3 g-md-4">
                    @foreach ($recentlyViewed as $product)
                        <div class="col-6 col-md-3">@include('front.partials.product-card')</div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection


@php
    $colorNames = collect(config('colors', []))
        ->mapWithKeys(fn($hex, $name) => [$name => __(ucfirst($name))])
        ->all();
@endphp

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // gallery: thumbnails, arrows, keyboard, swipe, click-to-zoom (zoom follows the mouse)
    const gallery = document.getElementById('gallery');
    if (gallery) {
        const main = gallery.querySelector('.gallery-main');
        const img = document.getElementById('gallery-image');
        const thumbs = [...gallery.querySelectorAll('.gallery-thumb')];
        const counter = document.getElementById('gallery-current');
        let index = 0;

        const show = (i) => {
            if (!thumbs.length) return;
            index = (i + thumbs.length) % thumbs.length;
            main.classList.remove('zoom');
            img.classList.add('switching');
            const next = new Image();
            next.onload = next.onerror = () => { img.src = thumbs[index].dataset.full; img.classList.remove('switching'); };
            next.src = thumbs[index].dataset.full;
            thumbs.forEach((t, n) => t.classList.toggle('active', n === index));
            thumbs[index].scrollIntoView({ block: 'nearest', inline: 'nearest' });
            if (counter) counter.textContent = index + 1;
        };

        thumbs.forEach((t, n) => t.addEventListener('click', () => show(n)));
        gallery.querySelectorAll('.gallery-nav').forEach((b) => b.addEventListener('click', (e) => { e.stopPropagation(); show(index + (+b.dataset.step)); }));

        main.addEventListener('click', () => main.classList.toggle('zoom'));
        main.addEventListener('mousemove', (e) => {
            const r = main.getBoundingClientRect();
            img.style.transformOrigin = ((e.clientX - r.left) / r.width * 100) + '% ' + ((e.clientY - r.top) / r.height * 100) + '%';
        });
        main.addEventListener('mouseleave', () => main.classList.remove('zoom'));

        document.addEventListener('keydown', (e) => {
            if (!thumbs.length || ['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) return;
            const rtl = document.dir === 'rtl';
            if (e.key === 'ArrowRight') show(index + (rtl ? -1 : 1));
            if (e.key === 'ArrowLeft') show(index + (rtl ? 1 : -1));
        });

        let startX = null;
        main.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; }, { passive: true });
        main.addEventListener('touchend', (e) => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) show(index + ((dx < 0) !== (document.dir === 'rtl') ? 1 : -1));
            startX = null;
        });
    }

    // size -> colors (JSON from /selectSize)
    const form = document.getElementById('add-to-cart');
    const box = document.getElementById('color-box');
    if (!form || !box) return;

    const colors = document.getElementById('colors');
    const colorName = document.getElementById('color-name');
    const priceLabel = document.getElementById('price-label');
    const pro = document.getElementById('product');
    const basePrice = priceLabel.textContent;
    const colorNames = @json($colorNames);
    const colorHex   = @json(config('colors', []));

    form.querySelectorAll('input[name=size]').forEach((radio) => radio.addEventListener('change', async () => {
        window.ShopProgress?.start();
        colors.innerHTML = '<div class="loader-ring" style="width:24px;height:24px;border-width:2px"></div>';
        box.hidden = false;
        try {
            const url = @json(route('selectSize')) + '?product=' + encodeURIComponent(pro.value) +'&size=' + encodeURIComponent(radio.value);
            const list = await (await fetch(url, { headers: { 'Accept': 'application/json' } })).json();
            colors.innerHTML = '';
            priceLabel.textContent = basePrice;
            list.forEach((v, i) => {
                const id = 'color-' + i;
                const input = Object.assign(document.createElement('input'), { type: 'radio', className: 'btn-check', name: 'color', id, value: v.color, required: true });
                const label = Object.assign(document.createElement('label'), { className: 'color-dot', htmlFor: id, title: colorNames[v.color] || v.color });
                // label.style.background = v.color;
                label.style.background = colorHex[v.color] || v.color; // value is a CSS color name chosen by the admin
                label.classList.add('color-' + v.color.replace(/[^a-z]/gi, ''));
                input.addEventListener('change', () => { priceLabel.textContent = v.price_label; colorName.textContent = colorNames[v.color] || v.color; });
                colors.append(input, label);
            });
        } finally {
            window.ShopProgress?.done();
        }
    }));
});
</script>
@endpush
