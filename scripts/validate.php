<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Curriculum;
use App\ExerciseRunner;

$filter = $argv[1] ?? null;
$modules = Curriculum::modules();
$lessonsById = [];
$exercisesById = [];
$errors = [];
$total = 0;

foreach ($modules as $module) {
    foreach ($module['lessons'] as $lesson) {
        if (isset($lessonsById[$lesson['id']])) {
            $errors[] = 'Duplikat ID lekcji: ' . $lesson['id'];
        }
        $lessonsById[$lesson['id']] = true;

        foreach (['title', 'summary', 'minutes', 'xp', 'objectives', 'content'] as $field) {
            if (!array_key_exists($field, $lesson)) {
                $errors[] = 'Lekcja ' . $lesson['id'] . ' nie ma pola ' . $field;
            }
        }

        if (!isset($lesson['exercise'])) {
            continue;
        }

        $exercise = $lesson['exercise'];
        $total++;
        if (isset($exercisesById[$exercise['id']])) {
            $errors[] = 'Duplikat ID zadania: ' . $exercise['id'];
        }
        $exercisesById[$exercise['id']] = true;

        foreach (['prompt', 'instructions', 'starterCode', 'solution', 'hints', 'tests'] as $field) {
            if (!array_key_exists($field, $exercise)) {
                $errors[] = 'Zadanie ' . $exercise['id'] . ' nie ma pola ' . $field;
            }
        }

        if (count($exercise['tests'] ?? []) === 0) {
            $errors[] = 'Zadanie ' . $exercise['id'] . ' nie ma testów.';
        }

        if ($filter !== null && $filter !== $module['id'] && $filter !== $lesson['id'] && $filter !== $exercise['id']) {
            continue;
        }
    }
}


// Walidacja angielskiej wersji treści (struktura, parytet testów z PL).
$modulesEn = Curriculum::modules('en');
if (count($modulesEn) !== count($modules)) {
    $errors[] = 'Inna liczba modułów EN niż PL: ' . count($modulesEn) . ' vs ' . count($modules);
}
$plLessonsForEn = [];
foreach ($modules as $plModuleForEn) {
    foreach ($plModuleForEn['lessons'] as $plLessonForEn) {
        $plLessonsForEn[$plLessonForEn['id']] = $plLessonForEn;
    }
}
foreach ($modulesEn as $enModule) {
    foreach ($enModule['lessons'] as $enLesson) {
        $enId = $enLesson['id'];
        $plLessonForEn = $plLessonsForEn[$enId] ?? null;
        if ($plLessonForEn === null) {
            $errors[] = 'Lekcja EN bez odpowiednika PL: ' . $enId;
            continue;
        }
        foreach (['title', 'summary', 'minutes', 'xp', 'objectives', 'content'] as $enField) {
            if (!array_key_exists($enField, $enLesson) || $enLesson[$enField] === '' || $enLesson[$enField] === []) {
                $errors[] = 'Lekcja EN ' . $enId . ' nie ma pola ' . $enField;
            }
        }
        if (!isset($enLesson['exercise'])) {
            $errors[] = 'Lekcja EN ' . $enId . ' nie ma zadania';
            continue;
        }
        $enExercise = $enLesson['exercise'];
        foreach (['prompt', 'instructions', 'starterCode', 'solution', 'hints', 'tests'] as $enField) {
            if (!array_key_exists($enField, $enExercise)) {
                $errors[] = 'Zadanie EN ' . ($enExercise['id'] ?? $enId) . ' nie ma pola ' . $enField;
            }
        }
        $plExerciseForEn = $plLessonForEn['exercise'] ?? null;
        if ($plExerciseForEn === null) {
            $errors[] = 'Zadanie EN bez odpowiednika PL: ' . $enId;
            continue;
        }
        if (count($enExercise['hints'] ?? []) !== count($plExerciseForEn['hints'] ?? [])) {
            $errors[] = 'Zadanie EN ' . $enExercise['id'] . ' ma inną liczbę podpowiedzi niż PL';
        }
        if (count($enExercise['tests'] ?? []) !== count($plExerciseForEn['tests'] ?? [])) {
            $errors[] = 'Zadanie EN ' . $enExercise['id'] . ' ma inną liczbę testów niż PL';
            continue;
        }
        foreach (($plExerciseForEn['tests'] ?? []) as $testIndex => $plTestCase) {
            $enTestCase = $enExercise['tests'][$testIndex] ?? [];
            foreach ($plTestCase as $testKey => $testValue) {
                if (in_array($testKey, ['name', 'message'], true)) {
                    continue;
                }
                if (!array_key_exists($testKey, $enTestCase) || $enTestCase[$testKey] !== $testValue) {
                    $errors[] = 'Test EN ' . $enExercise['id'] . " #$testIndex różni się w polu $testKey";
                }
            }
        }
    }
}

if ($errors !== []) {
    echo "BŁĘDY STRUKTURY:\n";
    foreach ($errors as $error) {
        echo ' - ' . $error . "\n";
    }
    exit(1);
}

$runner = new ExerciseRunner();
$passed = 0;
$failed = 0;
$started = microtime(true);

foreach ($modules as $module) {
    foreach ($module['lessons'] as $lesson) {
        if (!isset($lesson['exercise'])) {
            continue;
        }

        $exercise = $lesson['exercise'];
        if ($filter !== null && $filter !== $module['id'] && $filter !== $lesson['id'] && $filter !== $exercise['id']) {
            continue;
        }

        $result = $runner->runExercise($exercise['id'], $exercise['solution']);
        if ($result['passed']) {
            $passed++;
            echo "OK   " . $exercise['id'] . " (" . count($result['tests']) . " testów)\n";
            continue;
        }

        $failed++;
        echo "FAIL " . $exercise['id'] . "\n";
        foreach ($result['tests'] as $index => $test) {
            if ($test['passed']) {
                continue;
            }
            echo '     ' . ($index + 1) . '. ' . $test['name'] . ': ' . $test['message'] . "\n";
            if ($test['actual'] !== null || $test['expected'] !== null) {
                echo '        actual:   ' . formatValue($test['actual']) . "\n";
                echo '        expected: ' . formatValue($test['expected']) . "\n";
            }
            if (($test['console'] ?? '') !== '') {
                echo '        console:  ' . str_replace("\n", "\n                  ", $test['console']) . "\n";
            }
        }
    }
}

$duration = round(microtime(true) - $started, 2);
echo "\nWynik: {$passed} OK, {$failed} FAIL, {$total} zadań, {$duration}s\n";

if ($failed > 0) {
    exit(1);
}

function formatValue(mixed $value): string
{
    $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
    return $json === false ? gettype($value) : $json;
}
