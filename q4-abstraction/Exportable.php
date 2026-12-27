<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
