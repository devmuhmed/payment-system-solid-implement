<?php
require_once 'PaymentGatewayInterface.php';

class PayPalPayment implements PaymentGatewayInterface
{
    public function pay(float $amount): string
    {
        return "✅ Paid $$amount via PayPalPayment.";
    }
}
