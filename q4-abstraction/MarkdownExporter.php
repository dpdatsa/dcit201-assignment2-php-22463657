<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 4
declare(strict_types=1);

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');
        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        // A | inside a value would break the table, so escape it
        $values = array_map(fn($value) => str_replace('|', '\|', (string) $value), $row);
        return '| ' . implode(' | ', $values) . ' |';
    }

    // A blank line ends the table before the footer
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
