
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 1: Encapsulation Testing

declare(strict_types=1);

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

// Create a student record.
$student = new StudentRecord("22475283", "Mavis Akua Danquah");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Add valid course scores.
echo "----- Adding Course Scores -----\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 202", 75));
var_dump($student->addScore("DCIT 203", 68));

// Try adding a score above 100.
echo "\n----- Testing Invalid Scores -----\n";

var_dump($student->addScore("DCIT 204", 110));

// Try adding a course that already exists.
echo "\n----- Testing Duplicate Course -----\n";

var_dump($student->addScore("DCIT 201", 90));

// Try adding a badly formatted course code.
echo "\n----- Testing Invalid Course Code -----\n";

var_dump($student->addScore("dcit201", 80));

// Display the average and course count.
echo "\n----- Academic Summary -----\n";

echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";

// Display some course grades.
echo "\n----- Student Grades -----\n";

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202 Grade: " . $student->getGrade("DCIT 202") . "\n";
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 205 Grade: " . $student->getGrade("DCIT 205") . "\n";

// Test whether an empty name is rejected.
echo "\n----- Testing Empty Name -----\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test whether private scores can be accessed outside the class.
echo "\n----- Testing Private Scores -----\n";

try {
    $student->scores;
} catch (Error $e) {
    echo "Access denied: Scores are private.\n";
}

// Test whether the readonly student ID can be changed.
echo "\n----- Testing Readonly Student ID -----\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Access denied: Student ID cannot be changed.\n";
}

echo "\n===== TESTING COMPLETED =====\n";
