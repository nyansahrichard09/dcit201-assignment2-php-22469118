<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date)
    {
        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total Records: " . $count . "\n" .
            $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $output = $this->title . "\n";

        if (empty($rows)) {
            return $output . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output .= $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}