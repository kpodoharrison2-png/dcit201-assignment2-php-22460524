<?php
declare(strict_types=1);

/*
Name: Kpodo Harrison Agbenyega
Student ID: 22460524
Question: 4 - Abstraction
*/

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->title . "\n"
            . implode(',', $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => '"' . str_replace('"', '""', (string) $value) . '"',
            $row
        );

        return implode(',', $values) . "\n";
    }

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . "\n"
            . $this->stamp($this->date) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}