<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 3: Polymorphism (test program)

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$amount = 200.00;

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111111'), // a well known test number, not a real card
    new CashPayment(),
    new BankTransfer('Campus Bank'),
];

echo "--- Checkout ---\n";
$totalFees = 0;
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "--- Total fees ---\n";
printf("Total (expect 2.00 + 5.00 + 0.00 + 3.50 = 10.50): GHS %.2f\n", $totalFees);

echo "--- Invalid mobile money number ---\n";
try {
    new MobileMoney(Network::Telecel, '12345');
    echo "Bad number was accepted, which is wrong\n";
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}
