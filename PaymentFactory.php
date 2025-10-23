<?php
require_once 'StripePayment.php';
require_once 'PayPalPayment.php';
require_once 'FatoorahPayment.php';

class PaymentFactory
{
    public static function create(string $gateway): PaymentGatewayInterface
    {
        switch (strtolower($gateway)) {
            case 'stripe':
                return new StripePayment();
            case 'paypal':
                return new PayPalPayment();
            case 'fatoorah':
                return new FatoorahPayment();
            default:
                throw new Exception("Unsupported gateway: $gateway");
        }
    }
}
