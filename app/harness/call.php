<?php

/**
 * PHPQuest call-test harness.
 *
 * argv[1] = random marker token
 * argv[2] = JSON file with {expr, setup?}
 * argv[3] = learner solution file
 *
 * The harness intentionally lives in the same temporary directory as the
 * learner solution so open_basedir can stay very narrow.
 */

declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', 'stderr');
ini_set('html_errors', '0');

$pqToken = (string) ($argv[1] ?? 'token');
$pqTestFile = (string) ($argv[2] ?? '');
$pqSolutionFile = (string) ($argv[3] ?? '');
$pqMarker = "\n__PQ_RESULT_" . $pqToken . "__";
$pqDone = false;
$pqErrors = [];

$pqTest = json_decode((string) @file_get_contents($pqTestFile), true);
if (!is_array($pqTest)) {
    echo $pqMarker . json_encode([
        'status' => 'error',
        'class' => 'RuntimeException',
        'message' => 'Nieprawidłowa konfiguracja testu.',
        'line' => 0,
        'console' => '',
        'errors' => [],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE) . '__END__';
    exit(0);
}

set_error_handler(static function (int $severity, string $message, string $file, int $line) use (&$pqErrors): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    $pqErrors[] = [
        'type' => $severity,
        'message' => $message,
        'file' => basename($file),
        'line' => $line,
    ];

    return true;
});

register_shutdown_function(static function () use (&$pqDone, $pqMarker, &$pqErrors): void {
    if ($pqDone) {
        return;
    }

    $last = error_get_last();
    $message = $last['message'] ?? 'Program zakończył się przed wykonaniem testu.';

    echo $pqMarker . json_encode([
        'status' => 'fatal',
        'class' => 'FatalError',
        'message' => $message,
        'line' => $last['line'] ?? 0,
        'console' => '',
        'errors' => $pqErrors,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE) . '__END__';
});

if (!function_exists('__pq_normalize')) {
    function __pq_normalize(mixed $value, int $depth = 0): mixed
    {
        if ($depth > 8) {
            return '[max-depth]';
        }

        if (is_array($value)) {
            $result = [];
            foreach ($value as $key => $item) {
                $result[$key] = __pq_normalize($item, $depth + 1);
            }
            return $result;
        }

        if ($value instanceof \JsonSerializable) {
            return __pq_normalize($value->jsonSerialize(), $depth + 1);
        }

        if ($value instanceof \UnitEnum) {
            return [
                '__enum' => $value::class,
                'name' => $value->name,
                'value' => property_exists($value, 'value') ? $value->value : null,
            ];
        }

        if (is_object($value)) {
            return [
                '__class' => $value::class,
                'properties' => __pq_normalize(get_object_vars($value), $depth + 1),
            ];
        }

        if (is_resource($value)) {
            return ['__resource' => get_resource_type($value)];
        }

        if (is_float($value) && is_nan($value)) {
            return 'NAN';
        }

        if (is_float($value) && is_infinite($value)) {
            return $value > 0 ? 'INF' : '-INF';
        }

        return $value;
    }
}

$pqConsole = '';
$pqPayload = [];

try {
    ob_start();

    if (!empty($pqTest['setup'])) {
        eval((string) $pqTest['setup']);
    }

    require $pqSolutionFile;
    $pqConsole = (string) ob_get_clean();

    ob_start();
    $pqValue = eval('return (' . (string) ($pqTest['expr'] ?? 'null') . ');');
    $pqOutput = (string) ob_get_clean();

    $pqPayload = [
        'status' => 'ok',
        'value' => __pq_normalize($pqValue),
        'output' => $pqOutput,
        'console' => $pqConsole,
        'errors' => $pqErrors,
    ];
} catch (\Throwable $exception) {
    while (ob_get_level() > 0) {
        $pqConsole .= (string) ob_get_clean();
    }

    $pqPayload = [
        'status' => 'error',
        'class' => $exception::class,
        'message' => $exception->getMessage(),
        'line' => $exception->getLine(),
        'file' => basename($exception->getFile()),
        'console' => $pqConsole,
        'errors' => $pqErrors,
    ];
}

$pqDone = true;

echo $pqMarker . json_encode(
    $pqPayload,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE
) . '__END__';
