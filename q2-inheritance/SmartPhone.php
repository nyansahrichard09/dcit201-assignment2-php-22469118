<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 2: Inheritance

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Storage: " . $this->storageGB . "GB";
    }
}