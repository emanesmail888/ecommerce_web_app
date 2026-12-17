<?php

namespace App\Notifications;

use App\Models\ProductReview;

class NewReviewNotification extends AdminNotification
{
    public function __construct(private ProductReview $review)
    {
    }

    protected function payload(): array
    {
        return [
            'kind' => 'review',
            'title' => 'New :rate-star review',
            'body' => ':name reviewed :product',
            'params' => [
                'rate' => $this->review->rate,
                'name' => $this->review->user?->name,
                'product' => $this->review->product?->pro_name,
            ],
            'url' => route('product_details', $this->review->product_id, false),
            'icon' => 'fa-star',
            'color' => 'warning',
        ];
    }
}
