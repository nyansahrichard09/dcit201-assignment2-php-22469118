<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . " |\n";
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $header . $separator;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map('strval', $row)) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}