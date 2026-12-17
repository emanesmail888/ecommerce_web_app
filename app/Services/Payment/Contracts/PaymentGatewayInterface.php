<?php

namespace App\Services\Payment\Contracts;

use App\Models\Order;
use App\Services\Payment\PaymentResult;
use Illuminate\Http\Request;

/**
 * Every payment method implements this contract. The checkout only talks to
 * this interface – it never knows which concrete gateway it is using.
 */
interface PaymentGatewayInterface
{
    /** Unique key used in config/payment.php and in URLs (e.g. "paypal"). */
    public function key(): string;

    /** Start the payment. Either completes immediately or returns a redirect URL. */
    public function pay(Order $order): PaymentResult;

    /** Handle the customer coming back from the provider (capture / verify). */
    public function verify(Order $order, Request $request): PaymentResult;
}
