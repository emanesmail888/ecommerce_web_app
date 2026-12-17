<?php

namespace App\Services\Payment\Gateways;

use App\Models\Order;
use App\Services\Payment\Contracts\PaymentGatewayInterface;
use App\Services\Payment\PaymentResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Throwable;

/**
 * PayPal Checkout (Orders v2). The amount is always taken from the saved
 * order – the old code read it from a hidden form field, which a customer
 * could edit.
 */
class PaypalGateway implements PaymentGatewayInterface
{
    public function __construct(private array $config = [])
    {
    }

    public function key(): string
    {
        return 'paypal';
    }

    public function pay(Order $order): PaymentResult
    {
        try {
            $client = $this->client();

            $response = $client->createOrder([
                'intent' => 'CAPTURE',
                'application_context' => [
                    'return_url' => route('payment.return', ['order' => $order->id, 'gateway' => $this->key()]),
                    'cancel_url' => route('payment.cancel', ['order' => $order->id]),
                    'brand_name' => config('app.name'),
                    'user_action' => 'PAY_NOW',
                ],
                'purchase_units' => [[
                    'reference_id' => (string) $order->id,
                    'amount' => [
                        'currency_code' => $this->config['currency'] ?? 'USD',
                        'value' => $this->convert((float) $order->total),
                    ],
                ]],
            ]);

            $approve = collect($response['links'] ?? [])->firstWhere('rel', 'approve');

            if (empty($response['id']) || ! $approve) {
                Log::warning('PayPal createOrder failed', ['order' => $order->id, 'response' => $response]);

                return PaymentResult::failed(__('Could not connect to PayPal. Please try again.'));
            }

            return PaymentResult::redirect($approve['href'], $response['id']);
        } catch (Throwable $e) {
            Log::error('PayPal error: '.$e->getMessage(), ['order' => $order->id]);

            return PaymentResult::failed(__('Could not connect to PayPal. Please try again.'));
        }
    }

    public function verify(Order $order, Request $request): PaymentResult
    {
        $token = (string) $request->query('token');

        // The token PayPal sends back must be the PayPal order we created for THIS order.
        if ($token === '' || $token !== $order->transaction_id) {
            return PaymentResult::failed(__('Invalid payment reference.'));
        }

        try {
            $response = $this->client()->capturePaymentOrder($token);
        } catch (Throwable $e) {
            Log::error('PayPal capture error: '.$e->getMessage(), ['order' => $order->id]);

            return PaymentResult::failed(__('Payment could not be completed.'));
        }

        if (($response['status'] ?? null) !== 'COMPLETED') {
            return PaymentResult::failed(__('Payment could not be completed.'));
        }

        $captureId = data_get($response, 'purchase_units.0.payments.captures.0.id', $token);

        return PaymentResult::completed(paid: true, transactionId: $captureId);
    }

    private function client(): PayPalClient
    {
        $client = new PayPalClient();
        $client->setApiCredentials(config('paypal'));
        $client->getAccessToken();

        return $client;
    }

    private function convert(float $amount): string
    {
        $rate = (float) ($this->config['exchange_rate'] ?? 1) ?: 1;

        return number_format($amount * $rate, 2, '.', '');
    }
}
