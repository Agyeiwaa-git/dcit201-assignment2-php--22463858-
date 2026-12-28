//LUKEISHIA OSEI AGYEIWAA,22463858,Q1

<?php
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

header('Content-Type: text/plain'); // keeps the line breaks in a browser

function tryAdd(StudentRecord $record, string $code, float $score): void
{
    $result = $record->addScore($code, $score) ? "added" : "rejected";
    echo "$code ($score): $result\n";
}

$record = new StudentRecord("12345678", "  Ama Mensah  ");
echo "Student: {$record->getName()} ({$record->studentId})\n\n";

echo "Valid scores\n";
tryAdd($record, "DCIT 201", 85);
tryAdd($record, "MATH 223", 72.5);
tryAdd($record, "DCIT 203", 49);

echo "\nInvalid scores\n";
tryAdd($record, "DCIT 205", 105);  // above 100
tryAdd($record, "DCIT 201", 90);   // duplicate
tryAdd($record, "dcit201", 60);    // bad format

echo "\nCourses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n\n";

foreach (["DCIT 201", "MATH 223", "DCIT 203", "DCIT 211"] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

echo "\nProtection tests\n";
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Read scores: {$e->getMessage()}\n";
}

try {
    $record->studentId = "87654321";
} catch (Error $e) {
    echo "Change ID: {$e->getMessage()}\n";
}