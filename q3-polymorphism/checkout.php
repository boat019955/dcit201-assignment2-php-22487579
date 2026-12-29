<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 3: Polymorphism (one checkout for every payment method)

require_once __DIR__ . '/PaymentMethod.php';

// Never asks which class it was given. Each object supplies its own name and fee.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}
