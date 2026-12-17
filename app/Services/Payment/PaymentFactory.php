<?php

namespace App\Services\Payment;

use App\Services\Payment\Contracts\PaymentGatewayInterface;
use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;

/**
 * Factory Pattern: builds the right gateway object from a method key.
 *
 *   $gateway = $factory->make('paypal');   // PaypalGateway
 *   $result  = $gateway->pay($order);
 *
 * The list of gateways lives in config/payment.php.
 */
class PaymentFactory
{
    public function __construct(private Container $container)
    {
    }

    public function make(string $method): PaymentGatewayInterface
    {
        $config = config("payment.gateways.{$method}");

        if (! $config || empty($config['enabled'])) {
            throw new InvalidArgumentException(__('Unsupported payment method: :method', ['method' => $method]));
        }

        $gateway = $this->container->make($config['class'], ['config' => $config]);

        if (! $gateway instanceof PaymentGatewayInterface) {
            throw new InvalidArgumentException("{$config['class']} must implement PaymentGatewayInterface.");
        }

        return $gateway;
    }

    /** Enabled methods for the checkout page: key => [label, icon]. */
    public function available(): array
    {
        return collect(config('payment.gateways', []))
            ->filter(fn ($g) => ! empty($g['enabled']))
            ->map(fn ($g) => ['label' => __($g['label']), 'icon' => $g['icon'] ?? 'fa-credit-card'])
            ->all();
    }

    public function keys(): array
    {
        return array_keys($this->available());
    }
}
