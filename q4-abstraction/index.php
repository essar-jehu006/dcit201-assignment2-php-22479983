<?php
// Name: Essar Jehu | ID: 22479983 | Q4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama', 'Score' => 88],
    ['Student' => 'Kwame', 'Score' => 76],
    ['Student' => 'Esi', 'Score' => 92]
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-28');
$md = new MarkdownExporter('Lab 1 Scores', '2026-12-28');

echo $csv->export($rows) . "\n\n";
echo $md->export($rows) . "\n\n";

echo 'Saved CSV: ' . saveReport($csv, $rows, 'lab1') . "\n";
echo 'Saved MD: ' . saveReport($md, $rows, 'lab1') . "\n";

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Throwable $e) {
    echo 'Cannot instantiate ReportExporter: ' . $e->getMessage() . "\n";
}