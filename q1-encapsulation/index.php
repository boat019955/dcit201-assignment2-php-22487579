<?php 
declare(strict_types=1);
// Name: Emmanuel Boateng
// Student ID: 22487579
// Question 1: Encapsulation (test program)

require_once __DIR__ . '/StudentRecord.php';

// Shows a boolean as the word true or false
function show(bool $value): string
{
    return $value ? 'true' : 'false';
}

$record = new StudentRecord('10954321', '  Ama Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores (expect 0): {$record->getAverage()}\n";

echo "--- Valid scores ---\n";
echo 'DCIT 201, 85 (expect true): ' . show($record->addScore('DCIT 201', 85)) . "\n";
echo 'MATH 223, 72.5 (expect true): ' . show($record->addScore('MATH 223', 72.5)) . "\n";
echo 'UGRC 150, 44 (expect true): ' . show($record->addScore('UGRC 150', 44)) . "\n";

echo "--- Rejected scores ---\n";
echo 'Score of 120 (expect false): ' . show($record->addScore('DCIT 203', 120)) . "\n";
echo 'Score of -5 (expect false): ' . show($record->addScore('DCIT 203', -5)) . "\n";
echo 'Duplicate DCIT 201 (expect false): ' . show($record->addScore('DCIT 201', 90)) . "\n";
echo 'Bad code dcit201 (expect false): ' . show($record->addScore('dcit201', 60)) . "\n";

echo "--- Results ---\n";
echo "Score for DCIT 201: {$record->getScore('DCIT 201')}\n";
echo "Courses (expect 3): {$record->getCourseCount()}\n";
echo "Average (expect 67.17): {$record->getAverage()}\n";
echo "Grade for DCIT 201 (expect A): {$record->getGrade('DCIT 201')}\n";
echo "Grade for MATH 223 (expect B): {$record->getGrade('MATH 223')}\n";
echo "Grade for UGRC 150 (expect F): {$record->getGrade('UGRC 150')}\n";
echo "Grade for STAT 111 (expect N/A): {$record->getGrade('STAT 111')}\n";

echo "--- Errors that should be caught ---\n";
try {
    $record->setName('   ');
    echo "Empty name was accepted, which is wrong\n";
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    new StudentRecord('1234', 'Kofi Boateng');
    echo "Short ID was accepted, which is wrong\n";
} catch (InvalidArgumentException $e) {
    echo "Short ID: {$e->getMessage()}\n";
}

// PHP throws Error, not Exception, when access rules are broken
try {
    print_r($record->scores);
    echo "Scores were readable, which is wrong\n";
} catch (Error $e) {
    echo "Reading scores: {$e->getMessage()}\n";
}

try {
    $record->studentId = '99999999';
    echo "Student ID was changed, which is wrong\n";
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}
