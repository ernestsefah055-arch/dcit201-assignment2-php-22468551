<?php
// Name: Ernest Sefah Agyapong | Student ID: 22468551 | Question: Q4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student' => 'Pearl', 'score' => 91],
    ['student' => 'Ernest', 'score' => 78],
    ['student' => 'Esi', 'score' => 84],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-28');
$md = new MarkdownExporter('Lab 1 Scores', '2026-12-28');

echo $csv->export($rows) . "\n\n";
echo $md->export($rows) . "\n\n";

echo 'Saved CSV: ' . saveReport($csv, $rows, 'scores') . "\n";
echo 'Saved MD:  ' . saveReport($md, $rows, 'scores') . "\n";

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo "Cannot instantiate ReportExporter: {$e->getMessage()}\n";
}