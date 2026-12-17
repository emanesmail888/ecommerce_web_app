<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Contact;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    /** Cached for 5 minutes – the dashboard doesn't need second-by-second numbers. */
    public function stats(): array
    {
        return Cache::remember('admin:dashboard-stats', 300, fn () => [
            'revenue' => (float) Order::where('payment_status', PaymentStatus::Paid)->sum('total'),
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', OrderStatus::Pending)->count(),
            'products' => Product::count(),
            'low_stock' => Product::where('stock', '<=', OrderService::LOW_STOCK_THRESHOLD)->count(),
            'customers' => User::where(fn ($q) => $q->whereNull('admin')->orWhere('admin', 0))->count(),
            'messages' => Contact::count(),
        ]);
    }

    public function latestOrders(int $limit = 6)
    {
        return Order::with('user:id,name')->latest()->limit($limit)->get();
    }

    public function lowStockProducts(int $limit = 6)
    {
        return Product::forCard()
            ->where('stock', '<=', OrderService::LOW_STOCK_THRESHOLD)
            ->orderBy('stock')
            ->limit($limit)
            ->get();
    }
}
