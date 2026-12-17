<?php

namespace App\Notifications;

use App\Models\Order;

class NewOrderNotification extends AdminNotification
{
    public function __construct(private Order $order)
    {
    }

    protected function payload(): array
    {
        return [
            'kind' => 'order',
            'title' => 'New order #:id',
            'body' => ':name placed an order of :total (:method)',
            'params' => [
                'id' => $this->order->id,
                'name' => $this->order->user?->name,
                'total' => number_format((float) $this->order->total, 2),
                'method' => $this->order->payment_method,
            ],
            'url' => route('admin.orders.show', $this->order->id, false),
            'icon' => 'fa-shopping-bag',
            'color' => 'success',
        ];
    }
}
