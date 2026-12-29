<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 3: Polymorphism (what every payment method must be able to do)

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
