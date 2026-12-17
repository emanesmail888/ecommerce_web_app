<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\Payment\PaymentFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Return / cancel URLs for redirect-based gateways (PayPal, and any future one). */
class PaymentController extends Controller
{
    public function __construct(private OrderService $orders, private PaymentFactory $payments)
    {
    }

    public function return(Request $request, Order $order, string $gateway): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->payment_status === PaymentStatus::Paid) {
            return redirect()->route('profile.thankyou')->with('order_id', $order->id);
        }

        $result = $this->payments->make($gateway)->verify($order, $request);

        if (! $result->isCompleted()) {
            $this->orders->cancel($order);

            return redirect()->route('cart')->with('error', $result->message);
        }

        if ($result->paid) {
            $this->orders->markPaid($order, $result->transactionId);
        }
        $this->orders->placed($order);

        return redirect()->route('profile.thankyou')->with('order_id', $order->id);
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        if ($order->payment_status !== PaymentStatus::Paid) {
            $this->orders->cancel($order);
        }

        return redirect()->route('cart')->with('error', __('Payment was cancelled. Your cart is still here.'));
    }
}
