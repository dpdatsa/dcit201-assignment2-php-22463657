<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 3
declare(strict_types=1);

class MobileMoney implements PaymentMethod
{
    public function __construct(private Network $network, private string $phone)
    {
        // A 0 followed by 9 more digits
        if (!preg_match('/\A0\d{9}\z/', $phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0');
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}
