<?php 

require_once 'PaymentService.php';

$gateway = $_GET['gateway'] ?? 'stripe';

$amount = isset($_GET['amount']) ? (float) $_GET['amount'] : 0;

$paymentService = new PaymentService($gateway);

try {
    $paymentService->processPayment($gateway, $amount);
} catch (Exception $e) {
    echo $e->getMessage();
}