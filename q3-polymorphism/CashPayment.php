<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 3
declare(strict_types=1);

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
