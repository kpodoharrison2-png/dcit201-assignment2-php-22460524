<?php
declare(strict_types=1);

/*
Name: Kpodo Harrison Agbenyega
Student ID: 22460524
Question: 4 - Abstraction
*/

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

// Sample student score records
$rows = [
    ["Student" => "Ama", "Course" => "DCIT 201", "Score" => 85],
    ["Student" => "Kojo", "Course" => "STAT 111", "Score" => 78],
    ["Student" => "Abena", "Course" => "MATH 121", "Score" => 92]
];

$title = "Student Performance Report";
$date = date("Y-m-d");

// Create exporters
$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

// Display CSV report
echo "CSV REPORT\n";
echo "----------\n";
echo $csvExporter->export($rows);

// Display Markdown report
echo "\nMARKDOWN REPORT\n";
echo "---------------\n";
echo $markdownExporter->export($rows);

// Save both reports
echo "\nSAVING REPORTS\n";
echo "--------------\n";

$csvPath = saveReport($csvExporter, $rows, "student-report");
$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student-report"
);

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

// Test abstract class instantiation
echo "\nABSTRACT CLASS TEST\n";

try {
    $test = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Rejected: Cannot instantiate an abstract class.\n";
}