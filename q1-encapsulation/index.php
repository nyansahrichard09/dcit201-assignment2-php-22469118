<?php
declare(strict_types=1);

// Name: Nyansah Richard
// Student ID: 22469118
// Question 1: Encapsulation Test

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

$student = new StudentRecord("22469118", "Nyansah Richard");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Adding valid scores
echo "Adding Scores:\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 204", 76));
var_dump($student->addScore("MATH 121", 68));

// Testing invalid scores
echo "\nTesting Invalid Entries:\n";

var_dump($student->addScore("DCIT 205", 120));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("DCIT201", 75));

// Displaying results
echo "\nAcademic Results:\n";

echo "Total Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . number_format($student->getAverage(), 2) . "\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 204 Grade: " . $student->getGrade("DCIT 204") . "\n";
echo "MATH 121 Grade: " . $student->getGrade("MATH 121") . "\n";

echo "Unknown Course Grade: " . $student->getGrade("DCIT 299") . "\n";

// Testing name validation
echo "\nTesting Name Validation:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Demonstrating private property protection
echo "\nTesting Encapsulation:\n";

try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private scores cannot be accessed externally.\n";
}

// Demonstrating readonly property protection
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Student ID cannot be changed because it is readonly.\n";
}

echo "\n===== END OF TEST =====\n";