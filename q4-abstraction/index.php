
<?php
// Name: Mavis Akua Danquah
// Student ID: 22475283
// Question 4: Abstraction Testing

declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'functions.php';

echo "===== STUDENT REPORT EXPORTER =====\n\n";

// Student scores to be exported.
$students = [
    [
        "Student Name" => "Ama Mensah",
        "Student ID" => "22475281",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student Name" => "Kojo Asante",
        "Student ID" => "22475282",
        "Course" => "DCIT 201",
        "Score" => 72
    ],
    [
        "Student Name" => "Mavis Danquah",
        "Student ID" => "22475283",
        "Course" => "DCIT 201",
        "Score" => 90
    ]
];

$today = date('Y-m-d');

// Create the two exporters.
$csvExporter = new CsvExporter(
    "Student Lab Scores",
    $today
);

$markdownExporter = new MarkdownExporter(
    "Student Lab Scores",
    $today
);

// Display the CSV report.
echo "----- CSV REPORT -----\n\n";

$csvReport = $csvExporter->export($students);

echo $csvReport . "\n";

// Save the CSV report.
$csvPath = saveReport(
    $csvExporter,
    $students,
    "student_scores"
);

echo "\nCSV file saved to: " . $csvPath . "\n";

// Display the Markdown report.
echo "\n----- MARKDOWN REPORT -----\n\n";

$markdownReport = $markdownExporter->export($students);

echo $markdownReport . "\n";

// Save the Markdown report.
$markdownPath = saveReport(
    $markdownExporter,
    $students,
    "student_scores"
);

echo "\nMarkdown file saved to: " . $markdownPath . "\n";

// Test whether the abstract class can be instantiated.
echo "\n----- ABSTRACT CLASS TEST -----\n";

try {
    $report = new ReportExporter(
        "Test Report",
        $today
    );
} catch (Error $e) {
    echo "Error: ReportExporter is abstract and cannot be instantiated directly.\n";
}

echo "\n===== TESTING COMPLETED =====\n";
