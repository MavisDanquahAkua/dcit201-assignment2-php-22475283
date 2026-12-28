
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 3: Polymorphism Testing

declare(strict_types=1);

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'functions.php';

echo "===== ONLINE CHECKOUT SYSTEM =====\n\n";

// Create the different payment methods.
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

// Process each payment using the same checkout function.
echo "----- PAYMENT DETAILS -----\n";

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

// Display the total fees.
echo "\n----- TOTAL PAYMENT FEES -----\n";

echo "Total Fees: GHS " . number_format($totalFees, 2) . "\n";

// Test an invalid mobile money number.
echo "\n----- INVALID PHONE NUMBER TEST -----\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "241234567"
    );

    echo "Mobile money payment created successfully.\n";
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== TESTING COMPLETED =====\n";
