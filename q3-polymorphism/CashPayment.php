<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 3: Polymorphism (cash, no fee)

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0;
    }
}
