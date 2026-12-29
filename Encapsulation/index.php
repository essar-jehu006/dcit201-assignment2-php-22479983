<?php
// Name: Essar Jehu | ID: 22479983 | Q1: Encapsulation
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function boolText(bool $value): string
{
    if ($value) {
        return 'true';
    }
    return 'false';
}

$record = new StudentRecord('22479983', 'Essar Jehu');

echo 'Student: ' . $record->getName() . ' (' . $record->studentId . ')' . "\n";
echo 'Valid DCIT 201: ' . boolText($record->addScore('DCIT 201', 84.5)) . "\n";
echo 'Valid MATH 223: ' . boolText($record->addScore('MATH 223', 72)) . "\n";
echo 'Score > 100 rejected: ' . boolText($record->addScore('STAT 221', 105)) . "\n";
echo 'Duplicate rejected: ' . boolText($record->addScore('DCIT 201', 90)) . "\n";
echo 'Bad code rejected: ' . boolText($record->addScore('dcit201', 80)) . "\n";

echo 'Courses: ' . $record->getCourseCount() . "\n";
echo 'DCIT 201 Score: ' . $record->getScore('DCIT 201') . "\n";
echo 'Average: ' . $record->getAverage() . "\n";
echo 'Grade DCIT 201: ' . $record->getGrade('DCIT 201') . "\n";
echo 'Grade MATH 223: ' . $record->getGrade('MATH 223') . "\n";
echo 'Grade TESS 101: ' . $record->getGrade('TESS 301') . "\n";

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo 'Empty name caught: ' . $e->getMessage() . "\n";
}

try {
    $record->scores['DCIT 201'] = 100;
} catch (Throwable $e) {
    echo 'Private $scores caught: ' . $e->getMessage() . "\n";
}

try {
    $record->studentId = '22483679';
} catch (Throwable $e) {
    echo 'Readonly $studentId caught: ' . $e->getMessage() . "\n";
}
