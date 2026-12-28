<?php
declare(strict_types=1);
require __DIR__ . '/StudentRecord.php';

function show(string $label, bool $added): void
{
    echo $label . ': ' . ($added ? 'added' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;

show('DCIT 101 = 82', $record->addScore('DCIT 101', 82));
show('DCIT 103 = 67.5', $record->addScore('DCIT 103', 67.5));
show('MATH 121 = 74', $record->addScore('MATH 121', 74));
show('DCIT 105 = 120 (above 100)', $record->addScore('DCIT 105', 120));
show('DCIT 101 = 90 (duplicate)', $record->addScore('DCIT 101', 90));
show('dcit201 = 70 (bad format)', $record->addScore('dcit201', 70));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

foreach (['DCIT 101', 'DCIT 103', 'MATH 121', 'DCIT 999'] as $code) {
    echo "$code grade: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . PHP_EOL;
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo 'Access $scores: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Change $studentId: ' . $e->getMessage() . PHP_EOL;
}
