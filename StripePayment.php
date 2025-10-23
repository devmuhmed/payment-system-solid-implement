<?php
require_once 'PaymentGatewayInterface.php';

class StripePayment implements PaymentGatewayInterface
{
    public function pay(float $amount): string
    {
        return "✅ Paid $$amount via Stripe.";
    }
}
