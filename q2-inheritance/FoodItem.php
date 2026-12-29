<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 2: Inheritance (food items)

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    // $expiryDate is in Y-m-d format, for example 2027-03-31
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    // Y-m-d dates sort correctly as text, so they can be compared directly.
    // An item is still good on its expiry date.
    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: {$this->expiryDate}";
    }
}
