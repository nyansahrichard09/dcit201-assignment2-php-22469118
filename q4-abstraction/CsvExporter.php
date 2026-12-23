<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 4: Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map('strval', $row));
    }

    protected function formatFooter(int $count): string
    {
        return "Total Records: " . $count . "\n" . $this->stamp($this->date);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}