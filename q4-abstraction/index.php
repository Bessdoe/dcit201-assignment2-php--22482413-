//Name: Bess Edudzi Doe-Dartey
//Index Number: 22482413
//Question Number: 4
<?php

declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student_id' => '10987654', 'name' => 'Ama Mensah', 'score' => 88.5],
    ['student_id' => '10987655', 'name' => 'Kwame Boateng', 'score' => 74.0],
    ['student_id' => '10987656', 'name' => 'Efua Darko', 'score' => 92.0],
];

$csvExporter = new CsvExporter('DCIT 201 Lab Scores', '2026-12-29');
$mdExporter = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-29');

echo "=== CSV Export ===\n";
echo $csvExporter->export($rows) . "\n\n";

echo "=== Markdown Export ===\n";
echo $mdExporter->export($rows) . "\n\n";

$csvPath = saveReport($csvExporter, $rows, 'lab_scores');
$mdPath = saveReport($mdExporter, $rows, 'lab_scores');

echo "Saved CSV: {$csvPath}\n";
echo "Saved Markdown: {$mdPath}\n\n";

echo "=== Abstract Class Instantiation Check (try/catch) ===\n";
try {
    /** @phpstan-ignore-next-line */
    new ReportExporter('Test', '2026-12-29');
    echo "FAIL: ReportExporter should not be instantiable.\n";
} catch (Error $e) {
    echo 'PASS (ReportExporter cannot be instantiated): ' . $e->getMessage() . "\n";
}