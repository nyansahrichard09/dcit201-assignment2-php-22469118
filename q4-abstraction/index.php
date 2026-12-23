<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 4: Abstraction

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $exporter, array $rows, string $basename): string
{
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . '.' . $exporter->getFileExtension();
    $filepath = $outputDirectory . '/' . $filename;

    $content = $exporter->export($rows);

    if (file_put_contents($filepath, $content) === false) {
        throw new RuntimeException("Unable to save report.");
    }

    return 'output/' . $filename;
}

echo "===== STUDENT REPORT EXPORT SYSTEM =====\n\n";

$rows = [
    ['Student' => 'Richard Nyansah', 'Course' => 'DCIT 201', 'Score' => 85],
    ['Student' => 'Comfort Sarpong', 'Course' => 'DCIT 204', 'Score' => 76],
    ['Student' => 'Victor Amoah', 'Course' => 'MATH 121', 'Score' => 68]
];

$date = date('Y-m-d');

$csvExporter = new CsvExporter('Student Scores Report', $date);
$markdownExporter = new MarkdownExporter('Student Scores Report', $date);

echo "CSV REPORT:\n";
echo $csvExporter->export($rows) . "\n\n";

echo "MARKDOWN REPORT:\n";
echo $markdownExporter->export($rows) . "\n\n";

echo "Saving Reports:\n";

echo "CSV saved to: " . saveReport($csvExporter, $rows, 'student_scores') . "\n";

echo "Markdown saved to: " . saveReport($markdownExporter, $rows, 'student_scores') . "\n";

echo "\nTesting Abstract Class:\n";

try {
    $test = new ReportExporter('Test Report', $date);
} catch (Error $e) {
    echo "Error: Cannot instantiate an abstract class.\n";
}

echo "\n===== END OF TEST =====\n";