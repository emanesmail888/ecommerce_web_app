<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with('user:id,name,email')
            ->withCount('items')
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', ['orders' => $orders, 'statuses' => OrderStatus::cases()]);
    }

    public function show(Order $order): View
    {
        $order->load(['user.address', 'items.product:id,pro_name,pro_name_ar,image,pro_code']);

        return view('admin.orders.show', ['order' => $order, 'statuses' => OrderStatus::cases()]);
    }

    public function update(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(OrderStatus::class)]]);

        $orders->updateStatus($order, OrderStatus::from($data['status']));

        return back()->with('success', __('Order status updated.'));
    }
}
