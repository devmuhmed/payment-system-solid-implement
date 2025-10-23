<?php
require_once 'PaymentGatewayInterface.php';

class FatoorahPayment implements PaymentGatewayInterface
{
    public function pay(float $amount): string
    {
        return "✅ Paid $$amount via FatoorahPayment.";
    }
}
