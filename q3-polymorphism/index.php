<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "===== CAMPUS SHOP PAYMENT SYSTEM =====\n\n";

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

echo "Payment Results:\n";

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal Transaction Fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nTesting Invalid Mobile Money Number:\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo "Payment created successfully.\n";
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== END OF TEST =====\n";