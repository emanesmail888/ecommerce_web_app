<?php

namespace App\Services\Payment\Gateways;

use App\Models\Order;
use App\Services\Payment\Contracts\PaymentGatewayInterface;
use App\Services\Payment\PaymentResult;
use Illuminate\Http\Request;

/** Customer pays the courier – the order is confirmed immediately but stays unpaid. */
class CashOnDeliveryGateway implements PaymentGatewayInterface
{
    public function __construct(private array $config = [])
    {
    }

    public function key(): string
    {
        return 'cod';
    }

    public function pay(Order $order): PaymentResult
    {
        return PaymentResult::completed(paid: false);
    }

    public function verify(Order $order, Request $request): PaymentResult
    {
        return PaymentResult::completed(paid: false);
    }
}
