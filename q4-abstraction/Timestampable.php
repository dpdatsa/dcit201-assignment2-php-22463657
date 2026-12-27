<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
