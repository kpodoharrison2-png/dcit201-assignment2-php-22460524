<?php
declare(strict_types=1);

/*
Name: Kpodo Harrison Agbenyega
Student ID: 22460524
Question: 1 - Encapsulation
*/

require_once 'StudentRecord.php';

// Create a student record
$record = new StudentRecord("22460524", "Kpodo Harrison");

// Display student details
echo "STUDENT ACADEMIC RECORD\n";
echo "-----------------------\n";
echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n\n";

// Add valid scores
echo "ADDING SCORES\n";
echo "DCIT 201: " . ($record->addScore("DCIT 201", 85.0) ? "Added" : "Rejected") . "\n";
echo "STAT 111: " . ($record->addScore("STAT 111", 78.0) ? "Added" : "Rejected") . "\n";
echo "MATH 121: " . ($record->addScore("MATH 121", 65.0) ? "Added" : "Rejected") . "\n\n";

// Test invalid scores
echo "TESTING INVALID SCORES\n";
echo "Score above 100: " . ($record->addScore("DCIT 202", 110.0) ? "Added" : "Rejected") . "\n";
echo "Duplicate course: " . ($record->addScore("DCIT 201", 90.0) ? "Added" : "Rejected") . "\n";
echo "Bad course code: " . ($record->addScore("dcit201", 70.0) ? "Added" : "Rejected") . "\n\n";

// Display average and course count
echo "COURSE COUNT: " . $record->getCourseCount() . "\n";
echo "AVERAGE SCORE: " . number_format($record->getAverage(), 2) . "\n\n";

// Display grades
echo "STUDENT GRADES\n";
echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "STAT 111: " . $record->getGrade("STAT 111") . "\n";
echo "MATH 121: " . $record->getGrade("MATH 121") . "\n";
echo "DCIT 203: " . $record->getGrade("DCIT 203") . "\n\n";

// Test empty name
echo "TESTING EMPTY NAME\n";
try {
    $record->setName("");
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

// Test private scores property
echo "\nTESTING PRIVATE PROPERTY\n";
try {
    $record->scores;
} catch (Error $e) {
    echo "Access denied: " . $e->getMessage() . "\n";
}

// Test readonly student ID
echo "\nTESTING READONLY STUDENT ID\n";
try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Modification denied: " . $e->getMessage() . "\n";
}