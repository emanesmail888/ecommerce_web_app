<?php

namespace App\Services;

use App\Models\ProductReview;
use App\Models\User;
use App\Notifications\NewReviewNotification;

class ReviewService
{
    public function __construct(private AdminNotifier $notifier)
    {
    }

    public function create(User $user, int $productId, array $data): ProductReview
    {
        $review = ProductReview::create([
            'user_id' => $user->id,
            'product_id' => $productId,
            'rate' => $data['rate'],
            'review' => $data['review'] ?? null,
        ]);

        $this->notifier->notify(new NewReviewNotification($review->load('product', 'user')));

        return $review;
    }

    /** Only the author (or an admin) can delete a review. */
    public function delete(User $user, ProductReview $review): bool
    {
        if ($review->user_id !== $user->id && ! $user->isAdmin()) {
            return false;
        }

        return (bool) $review->delete();
    }
}
