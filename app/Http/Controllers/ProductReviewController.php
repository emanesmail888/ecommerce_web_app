<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Product;
use App\Models\ProductReview;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductReviewController extends Controller
{
    public function __construct(private ReviewService $reviews)
    {
    }

    public function storeReview(ReviewRequest $request, Product $product): RedirectResponse
    {
        $this->reviews->create($request->user(), $product->id, $request->validated());

        return back()->with('success', __('Thank you! Your review was published.'));
    }

    public function deleteReview(Request $request, ProductReview $review): RedirectResponse
    {
        abort_unless($this->reviews->delete($request->user(), $review), 403);

        return back()->with('success', __('Review deleted.'));
    }
}
