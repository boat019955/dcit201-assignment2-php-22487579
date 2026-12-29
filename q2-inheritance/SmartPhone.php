<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 2: Inheritance (smartphones)

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    // parent here means ElectronicItem, so the warranty is already included
    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb} GB";
    }
}
