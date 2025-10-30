<?php
require_once 'StripePayment.php';
require_once 'PayPalPayment.php';
require_once 'FatoorahPayment.php';

class PaymentFactory
{
    public static function create(string $gateway): PaymentGatewayInterface
    {
        return match(strtolower($gateway)) {
            'stripe' => new StripePayment(),
            'paypal' => new PayPalPayment(),
            'fatoorah' => new FatoorahPayment(),
            default => throw new Exception("Unsupported gateway: $gateway"),
        };
    }
}
