<?php

declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

/** @var PaymentMethod[] $methods */
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4242424242424242'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

echo "=== Checkout Results (GHS 200.00 each) ===\n";
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal of all fees: GHS " . number_format($totalFees, 2, '.', '') . "\n\n";

echo "=== Invalid Mobile Money Test (try/catch) ===\n";
try {
    new MobileMoney(Network::Telecel, '241234567');
    echo "FAIL: Invalid phone number was accepted.\n";
} catch (InvalidArgumentException $e) {
    echo 'PASS (invalid phone rejected): ' . $e->getMessage() . "\n";
}