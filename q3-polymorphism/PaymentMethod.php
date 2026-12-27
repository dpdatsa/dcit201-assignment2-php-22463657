<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
