<?php

namespace App\Notifications;

use App\Models\Product;

class LowStockNotification extends AdminNotification
{
    public function __construct(private Product $product)
    {
    }

    protected function payload(): array
    {
        return [
            'kind' => 'stock',
            'title' => 'Low stock',
            'body' => ':product has only :stock left',
            'params' => ['product' => $this->product->pro_name, 'stock' => $this->product->stock],
            'url' => route('product.edit', $this->product->id, false),
            'icon' => 'fa-exclamation-triangle',
            'color' => 'warning',
        ];
    }
}
