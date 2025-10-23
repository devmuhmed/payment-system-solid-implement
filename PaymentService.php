<?php
require_once 'PaymentFactory.php';

class PaymentService
{
    public function processPayment(string $gateway, float $amount): string
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Amount must be > 0");
        }

        $gatewayInstance = PaymentFactory::create($gateway);

        return $gatewayInstance->pay($amount);
    }
}
