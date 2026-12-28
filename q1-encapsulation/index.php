<?php
// Name: Ernest Sefah Agyapong | Student ID: 22468551 | Question: Q1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22468551', '  Ernest Sefah Agyapong  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";

var_dump($record->addScore('DCIT 201', 84.0));   // true
var_dump($record->addScore('DCIT 203', 73.5));   // true
var_dump($record->addScore('MATH 223', 102.0));  // false (> 100)
var_dump($record->addScore('DCIT 201', 90.0));   // false (duplicate)
var_dump($record->addScore('dcit201', 80.0));   // false (bad format)

echo "Course count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 grade: {$record->getGrade('DCIT 201')}\n";
echo "DCIT 203 grade: {$record->getGrade('DCIT 203')}\n";
echo "STAT 211 grade: {$record->getGrade('STAT 211')}\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: {$e->getMessage()}\n";
}

try {
    $record->scores = [];
} catch (Error $e) {
    echo "Private \$scores blocked: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Readonly \$studentId blocked: {$e->getMessage()}\n";
}