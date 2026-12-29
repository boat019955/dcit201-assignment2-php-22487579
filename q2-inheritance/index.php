<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 2: Inheritance (test program)

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-29';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-08-31');
$milk = new FoodItem('Fresh Milk 1L', 25.00, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180.00, 'EL-001', 12);
$phone = new SmartPhone('Campus Phone X', 2500.00, 'SP-001', 24, 128);

echo "--- Summaries ---\n";
foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "--- Expiry check for {$today} ---\n";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

echo "--- 10% discount on the phone ---\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
echo 'New price (expect 2250): ' . $phone->getPrice() . "\n";

try {
    $phone->applyDiscount(150);
    echo "Discount of 150% was accepted, which is wrong\n";
} catch (InvalidArgumentException $e) {
    echo "Discount of 150%: {$e->getMessage()}\n";
}

echo "--- A SmartPhone is a Product ---\n";
echo 'Phone instanceof Product: ' . ($phone instanceof Product ? 'true' : 'false') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class($kettle) . "\n";
