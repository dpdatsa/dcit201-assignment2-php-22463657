<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 2
declare(strict_types=1);

class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, private int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", {$this->storageGb} GB storage";
    }
}
