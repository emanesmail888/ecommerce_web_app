<?php

use App\Services\Payment\Gateways\CashOnDeliveryGateway;
use App\Services\Payment\Gateways\PaypalGateway;

return [
    /*
    | Every payment method the shop offers. The PaymentFactory builds the
    | gateway class from this map, so adding Stripe / Paymob / Fawry later is:
    |   1) create a class implementing PaymentGatewayInterface
    |   2) add one line here
    */
    'gateways' => [
        'cod' => [
            'class' => CashOnDeliveryGateway::class,
            'enabled' => true,
            'label' => 'Cash on delivery',
            'icon' => 'fa-money',
        ],
        'paypal' => [
            'class' => PaypalGateway::class,
            'enabled' => (bool) env('PAYPAL_ENABLED', true),
            'label' => 'PayPal',
            'icon' => 'fa-paypal',
            // PayPal does not accept EGP; amounts are converted with this rate (1 EGP = x USD).
            'currency' => env('PAYPAL_CURRENCY', 'USD'),
            'exchange_rate' => (float) env('PAYPAL_EXCHANGE_RATE', 1),
        ],
    ],

    'default' => 'cod',
];
