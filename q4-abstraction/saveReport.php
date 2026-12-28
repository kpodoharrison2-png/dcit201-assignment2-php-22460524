<?php
declare(strict_types=1);

/*
Name: Kpodo Harrison Agbenyega
Student ID: 22460524
Question: 4 - Abstraction
*/

require_once 'Exportable.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . '.' . $exporter->getFileExtension();
    $filePath = $outputDirectory . '/' . $filename;

    $content = $exporter->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Unable to save report.");
    }

    return 'output/' . $filename;
}