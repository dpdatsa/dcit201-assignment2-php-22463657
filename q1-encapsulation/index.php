<?php
// Name: Datsa Adeline Phidelia | Student ID: 22463657 | Question 1
declare(strict_types=1);

require __DIR__ . '/StudentRecord.php';

// Runs an action that should fail and prints the reason
function expectFailure(string $label, callable $action): void
{
    try {
        $action();
        echo "$label: no error (unexpected)\n";
    } catch (Throwable $e) {
        echo "$label: {$e->getMessage()}\n";
    }
}

$student = new StudentRecord('22463657', '  Datsa Adeline Phidelia  ');
echo "Record: {$student->studentId}, {$student->getName()}\n";
echo "Average with no scores: {$student->getAverage()}\n\n";

$tests = [
    ['DCIT 201', 84],
    ['MATH 223', 76.5],
    ['STAT 221', 58],
    ['DCIT 203', 105],  // above 100
    ['DCIT 205', -1],   // below 0
    ['DCIT 201', 90],   // duplicate
    ['dcit201', 70],    // badly formatted
];

foreach ($tests as [$code, $score]) {
    $result = $student->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "\nScore for DCIT 201: {$student->getScore('DCIT 201')}\n";
echo "Courses: {$student->getCourseCount()}\n";
echo "Average: {$student->getAverage()}\n";

foreach (['DCIT 201', 'MATH 223', 'STAT 221', 'UGBS 104'] as $code) {
    echo "Grade for $code: {$student->getGrade($code)}\n";
}

echo "\n";
expectFailure('Short ID', fn() => new StudentRecord('1234', 'Test'));
expectFailure('Empty name', fn() => $student->setName('   '));
expectFailure('Read $scores', function () use ($student) {
    return $student->scores;
});
expectFailure('Change $studentId', function () use ($student) {
    $student->studentId = '00000000';
});
