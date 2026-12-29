<?php

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

echo "=== 1. Creating StudentRecord & Checking Empty Record ===\n";
$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo 'ID: ' . $record->studentId . "\n";
echo 'Name: ' . $record->getName() . "\n";
echo 'Initial course count: ' . $record->getCourseCount() . "\n";
echo 'Initial average: ' . $record->getAverage() . "\n";
echo 'Missing course grade: ' . $record->getGrade('DCIT 201') . "\n\n";

echo "=== 2. Adding Valid Scores ===\n";
$added1 = $record->addScore('DCIT 201', 84.5);
$added2 = $record->addScore('MATH 203', 76.0);
$added3 = $record->addScore('PHYS 205', 43.0);
echo 'DCIT 201 added: ' . ($added1 ? 'true' : 'false') . "\n";
echo 'MATH 203 added: ' . ($added2 ? 'true' : 'false') . "\n";
echo 'PHYS 205 added: ' . ($added3 ? 'true' : 'false') . "\n";
echo 'Course count: ' . $record->getCourseCount() . "\n";
echo 'Average: ' . $record->getAverage() . "\n\n";

echo "=== 3. Rejecting Invalid Scores & Course Codes ===\n";
echo 'Score > 100 (105.0) rejected: ' . (!$record->addScore('STAT 207', 105.0) ? 'yes' : 'no') . "\n";
echo 'Score < 0 (-5.0) rejected: ' . (!$record->addScore('STAT 207', -5.0) ? 'yes' : 'no') . "\n";
echo 'Duplicate course (DCIT 201) rejected: ' . (!$record->addScore('DCIT 201', 90.0) ? 'yes' : 'no') . "\n";
echo 'Bad format (dcit201) rejected: ' . (!$record->addScore('dcit201', 80.0) ? 'yes' : 'no') . "\n";
echo 'Bad format (DCIT201) rejected: ' . (!$record->addScore('DCIT201', 80.0) ? 'yes' : 'no') . "\n";
echo 'Bad format (DCIT 2011) rejected: ' . (!$record->addScore('DCIT 2011', 80.0) ? 'yes' : 'no') . "\n\n";

echo "=== 4. Grades & Scores ===\n";
foreach (['DCIT 201', 'MATH 203', 'PHYS 205', 'STAT 207'] as $course) {
    $score = $record->getScore($course);
    $scoreText = $score === null ? 'null' : (string) $score;
    echo "{$course}: score={$scoreText}, grade={$record->getGrade($course)}\n";
}
echo "\n";

echo "=== 5. Guardrail Checks (try/catch) ===\n";

try {
    $record->setName('   ');
    echo "FAIL: Empty name was accepted.\n";
} catch (InvalidArgumentException $e) {
    echo 'PASS (empty name rejected): ' . $e->getMessage() . "\n";
}

try {
    new StudentRecord('12345', 'Kwame Boateng');
    echo "FAIL: Invalid student ID was accepted.\n";
} catch (InvalidArgumentException $e) {
    echo 'PASS (invalid student ID rejected): ' . $e->getMessage() . "\n";
}

try {
    /** @phpstan-ignore-next-line */
    $record->scores = [];
    echo "FAIL: \$scores was accessible from outside.\n";
} catch (Error $e) {
    echo 'PASS ($scores cannot be accessed from outside): ' . $e->getMessage() . "\n";
}

try {
    /** @phpstan-ignore-next-line */
    $record->studentId = '99999999';
    echo "FAIL: \$studentId was modified.\n";
} catch (Error $e) {
    echo 'PASS ($studentId cannot be changed): ' . $e->getMessage() . "\n";
}