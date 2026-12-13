<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Curriculum;
use App\ExerciseRunner;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

$action = (string) ($_GET['action'] ?? '');

try {
    switch ($action) {
        case 'bootstrap':
            respond([
                'ok' => true,
                'curriculum' => Curriculum::publicData(),
                'server' => [
                    'php' => PHP_VERSION,
                    'time' => date(DATE_ATOM),
                ],
            ]);
            break;

        case 'run':
            requireMethod('POST');
            $payload = jsonInput();
            $exerciseId = trim((string) ($payload['exerciseId'] ?? ''));
            $code = (string) ($payload['code'] ?? '');

            if ($exerciseId === '') {
                fail('Brak identyfikatora zadania.', 422);
            }
            if (trim($code) === '') {
                fail('Napisz trochę kodu, zanim uruchomisz testy.', 422);
            }

            $runner = new ExerciseRunner();
            respond(['ok' => true, 'result' => $runner->runExercise($exerciseId, $code)]);
            break;

        case 'playground':
            requireMethod('POST');
            $payload = jsonInput();
            $code = (string) ($payload['code'] ?? '');
            if (trim($code) === '') {
                fail('Edytor jest pusty.', 422);
            }

            $runner = new ExerciseRunner();
            respond(['ok' => true, 'result' => $runner->runPlayground($code)]);
            break;

        case 'solution':
            $exerciseId = trim((string) ($_GET['id'] ?? ''));
            if ($exerciseId === '') {
                fail('Brak identyfikatora zadania.', 422);
            }

            $solution = Curriculum::solutionPayload($exerciseId);
            if ($solution === null) {
                fail('Nie znaleziono rozwiązania.', 404);
            }

            respond(['ok' => true, 'solution' => $solution]);
            break;

        case 'health':
            respond([
                'ok' => true,
                'php' => PHP_VERSION,
                'content' => Curriculum::publicData()['totals'],
            ]);
            break;

        default:
            fail('Nieznana akcja API.', 404);
    }
} catch (\InvalidArgumentException $exception) {
    fail($exception->getMessage(), 422);
} catch (\Throwable $exception) {
    error_log('[PHPQuest] ' . $exception::class . ': ' . $exception->getMessage() . ' w ' . $exception->getFile() . ':' . $exception->getLine());
    fail(
        PHP_SAPI === 'cli' || (bool) ($_GET['debug'] ?? false)
            ? $exception->getMessage()
            : 'Serwer napotkał błąd podczas wykonywania operacji.',
        500
    );
}

/**
 * @param array<string, mixed> $data
 */
function respond(array $data, int $status = 200): never
{
    http_response_code($status);
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_PARTIAL_OUTPUT_ON_ERROR
    );
    exit;
}

function fail(string $message, int $status): never
{
    respond(['ok' => false, 'error' => $message], $status);
}

function requireMethod(string $method): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== $method) {
        header('Allow: ' . $method);
        fail('Ta akcja wymaga metody ' . $method . '.', 405);
    }
}

/**
 * @return array<string, mixed>
 */
function jsonInput(): array
{
    $length = (int) ($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($length > 200000) {
        fail('Żądanie jest zbyt duże.', 413);
    }

    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        fail('Puste żądanie.', 422);
    }

    try {
        $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
    } catch (\JsonException) {
        fail('Nieprawidłowy JSON w żądaniu.', 422);
    }

    if (!is_array($data)) {
        fail('Żądanie musi być obiektem JSON.', 422);
    }

    return $data;
}
