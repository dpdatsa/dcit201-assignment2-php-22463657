<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 4
declare(strict_types=1);

require __DIR__ . '/Exportable.php';
require __DIR__ . '/Timestampable.php';
require __DIR__ . '/ReportExporter.php';
require __DIR__ . '/CsvExporter.php';
require __DIR__ . '/MarkdownExporter.php';
require __DIR__ . '/saveReport.php';

chdir(__DIR__); // so the output folder is always created inside this question

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 86],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10000003', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-27'),
    new MarkdownExporter('Lab Scores', '2026-12-27'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', '2026-12-27');
} catch (Error $e) {
    echo "Error: {$e->getMessage()}\n";
}
