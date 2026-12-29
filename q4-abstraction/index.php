<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 4: Abstraction (test program)

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student ID' => '10954321', 'Name' => 'Mensah, Ama', 'Lab Score' => 18],
    ['Student ID' => '10967890', 'Name' => 'Boateng, Kofi', 'Lab Score' => 15.5],
    ['Student ID' => '10971122', 'Name' => 'Owusu, Yaw', 'Lab Score' => 12],
];

$title = 'DCIT 201 Lab Scores';
$date = '2026-12-29';

$exporters = [
    new CsvExporter($title, $date),
    new MarkdownExporter($title, $date),
];

foreach ($exporters as $exporter) {
    echo '--- ' . get_class($exporter) . " ---\n";
    echo $exporter->export($rows);
    echo 'Saved to: ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

echo "--- Creating a ReportExporter directly ---\n";
try {
    new ReportExporter($title, $date);
    echo "It was created, which is wrong\n";
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
