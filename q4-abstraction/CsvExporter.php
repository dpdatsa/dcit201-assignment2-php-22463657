<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 4
declare(strict_types=1);

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];
        foreach ($row as $value) {
            $value = (string) $value;
            // Quote values that contain a comma, quote or line break
            if (strpbrk($value, ",\"\r\n") !== false) {
                $value = '"' . str_replace('"', '""', $value) . '"';
            }
            $values[] = $value;
        }
        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
