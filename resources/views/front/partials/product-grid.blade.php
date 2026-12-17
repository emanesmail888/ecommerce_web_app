{{-- Returned on its own for AJAX filter / sort / pagination requests. --}}
@if ($products->isEmpty())
    <div class="empty-state">
        <i class="fa fa-search"></i>
        <h5>{{ __('No products found') }}</h5>
        <p class="text-muted">{{ __('Try another price range or category.') }}</p>
    </div>
@else
    <p class="text-muted small mb-3">{{ __('Showing :from–:to of :total products', ['from' => $products->firstItem(), 'to' => $products->lastItem(), 'total' => $products->total()]) }}</p>
    <div class="row g-3 g-md-4">
        @foreach ($products as $product)
            <div class="col-6 col-md-4">
                @include('front.partials.product-card', ['eager' => $loop->index < 3])
            </div>
        @endforeach
    </div>
    <div class="mt-4 d-flex justify-content-center">
        {{ $products->onEachSide(1)->links() }}
    </div>
@endif
