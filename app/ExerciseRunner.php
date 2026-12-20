<?php

declare(strict_types=1);

namespace App;

final class ExerciseRunner
{
    private const MAX_CODE_BYTES = 30000;
    private const MAX_TESTS = 12;
    private const DEFAULT_TIMEOUT = 3;

    /**
     * @return array<string, mixed>
     */
    public function runExercise(string $exerciseId, string $code): array
    {
        $found = Curriculum::findExercise($exerciseId);
        if ($found === null) {
            throw new \InvalidArgumentException(Lang::t('Nie znaleziono takiego zadania.', 'No such exercise was found.'));
        }

        $exercise = $found['lesson']['exercise'];
        $tests = $exercise['tests'] ?? [];
        if ($tests === []) {
            throw new \RuntimeException(Lang::t('To zadanie nie ma jeszcze skonfigurowanych testów.', 'This exercise has no tests configured yet.'));
        }

        $code = Sandbox::normalizeCode($code);
        if (strlen($code) > self::MAX_CODE_BYTES) {
            throw new \InvalidArgumentException(Lang::t('Kod jest zbyt długi (limit 30 kB).', 'The code is too long (30 kB limit).'));
        }

        $runDirectory = Sandbox::makeRunDirectory();
        $solutionPath = $runDirectory . '/solution.php';
        file_put_contents($solutionPath, $code);

        $harnessPath = $runDirectory . '/runner.php';
        copy(PQ_APP . '/harness/call.php', $harnessPath);

        $results = [];
        $console = '';
        $warnings = [];
        $started = microtime(true);

        try {
            foreach (array_slice($tests, 0, self::MAX_TESTS) as $index => $test) {
                $testStarted = microtime(true);
                try {
                    $result = $this->runTest($test, $code, $runDirectory, $solutionPath, $harnessPath);
                } catch (\Throwable $exception) {
                    $result = [
                        'passed' => false,
                        'message' => Lang::t('Błąd wykonania testu: ', 'Test execution error: ') . $exception->getMessage(),
                        'actual' => null,
                        'expected' => null,
                        'console' => '',
                        'warnings' => [],
                    ];
                }

                $result['name'] = (string) ($test['name'] ?? ('Test ' . ($index + 1)));
                $result['durationMs'] = (int) round((microtime(true) - $testStarted) * 1000);
                $results[] = $result;

                if (($result['console'] ?? '') !== '') {
                    $console .= ($console === '' ? '' : "\n") . $result['console'];
                }
                if (!empty($result['warnings'])) {
                    $warnings = array_merge($warnings, $result['warnings']);
                }
            }
        } finally {
            Sandbox::deleteDirectory($runDirectory);
        }

        $passed = $results !== [] && !in_array(false, array_column($results, 'passed'), true);

        return [
            'passed' => $passed,
            'tests' => $results,
            'console' => trim($console),
            'warnings' => array_values(array_unique($warnings)),
            'durationMs' => (int) round((microtime(true) - $started) * 1000),
            'xp' => $passed ? (int) $found['lesson']['xp'] : 0,
        ];
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runTest(array $test, string $code, string $runDirectory, string $solutionPath, string $harnessPath): array
    {
        $mode = (string) ($test['mode'] ?? 'call');
        $timeout = min(6, max(1, (int) ($test['timeout'] ?? self::DEFAULT_TIMEOUT)));

        return match ($mode) {
            'call' => $this->runCallTest($test, $runDirectory, $solutionPath, $harnessPath, $timeout),
            'output' => $this->runOutputTest($test, $code, $runDirectory, $timeout),
            'source' => $this->runSourceTest($test, $code),
            default => [
                'passed' => false,
                'message' => Lang::t('Nieznany typ testu: ', 'Unknown test type: ') . $mode,
                'actual' => null,
                'expected' => null,
                'console' => '',
                'warnings' => [],
            ],
        };
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runCallTest(array $test, string $runDirectory, string $solutionPath, string $harnessPath, int $timeout): array
    {
        $token = bin2hex(random_bytes(10));
        $configPath = $runDirectory . '/test-' . $token . '.json';
        $config = [
            'expr' => (string) ($test['expr'] ?? 'null'),
            'setup' => $test['setup'] ?? null,
        ];
        file_put_contents($configPath, json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $run = Sandbox::runPhp(
            $harnessPath,
            [$token, $configPath, $solutionPath],
            '',
            $timeout,
            $runDirectory
        );

        if ($run['timedOut']) {
            return $this->failure(
                Lang::t('Przekroczono limit czasu (', 'Time limit exceeded (') . $timeout . Lang::t(' s). Sprawdź, czy nie ma nieskończonej pętli.', ' s). Check for an infinite loop.'),
                null,
                $test['expect'] ?? null,
                $this->cleanStderr($run['stderr'], $runDirectory),
                []
            );
        }

        if ($run['truncated']) {
            return $this->failure(
                Lang::t('Program wygenerował zbyt dużo danych wyjściowych.', 'The program produced too much output.'),
                null,
                $test['expect'] ?? null,
                '',
                []
            );
        }

        $marker = "\n__PQ_RESULT_" . $token . "__";
        $position = strrpos($run['stdout'], $marker);
        if ($position === false) {
            $details = trim($this->cleanStderr($run['stderr'], $runDirectory) . "\n" . $this->cleanStdout($run['stdout']));
            return $this->failure(
                Lang::t('Test nie zwrócił wyniku. Upewnij się, że kod nie kończy programu przez exit/die i nie zawiera błędu składni.', 'The test returned no result. Make sure the code does not terminate the program via exit/die and contains no syntax error.') . ($details !== '' ? "\n" . $details : ''),
                null,
                null,
                '',
                []
            );
        }

        $jsonStart = $position + strlen($marker);
        $jsonEnd = strpos($run['stdout'], '__END__', $jsonStart);
        if ($jsonEnd === false) {
            return $this->failure(
                Lang::t('Nie udało się odczytać wyniku testu.', 'Failed to read the test result.'),
                null,
                null,
                $this->cleanStdout(substr($run['stdout'], 0, $position)),
                []
            );
        }

        $payload = json_decode(substr($run['stdout'], $jsonStart, $jsonEnd - $jsonStart), true);
        if (!is_array($payload)) {
            return $this->failure(Lang::t('Nie udało się zdekodować wyniku testu.', 'Failed to decode the test result.'), null, null, '', []);
        }

        $console = $this->cleanOutput((string) ($payload['console'] ?? ''));
        $warnings = [];
        foreach (($payload['errors'] ?? []) as $error) {
            $warnings[] = (string) ($error['message'] ?? Lang::t('Ostrzeżenie PHP', 'PHP warning'));
        }

        $expectedThrow = isset($test['throws']) ? (string) $test['throws'] : null;
        if ($expectedThrow !== null) {
            if (($payload['status'] ?? '') === 'error') {
                $actualClass = (string) ($payload['class'] ?? '');
                $classMatches = $actualClass === $expectedThrow
                    || str_ends_with($actualClass, '\\' . $expectedThrow);

                $messageContains = isset($test['messageContains']) ? (string) $test['messageContains'] : null;
                $messageMatches = $messageContains === null || str_contains((string) ($payload['message'] ?? ''), $messageContains);

                if ($classMatches && $messageMatches) {
                    return [
                        'passed' => true,
                        'message' => Lang::t('Wyjątek ', 'Exception ') . $actualClass . Lang::t(' został poprawnie zgłoszony.', ' was thrown correctly.'),
                        'actual' => $actualClass,
                        'expected' => $expectedThrow,
                        'console' => $console,
                        'warnings' => $warnings,
                    ];
                }

                return $this->failure(
                    Lang::t('Zgłoszono inny wyjątek: ', 'A different exception was thrown: ') . $actualClass . ' — ' . $this->scrubPaths((string) ($payload['message'] ?? ''), $runDirectory),
                    $actualClass,
                    $expectedThrow,
                    $console,
                    $warnings
                );
            }

            return $this->failure(
                Lang::t('Oczekiwano wyjątku ', 'Expected exception ') . $expectedThrow . Lang::t(', ale kod zakończył się poprawnie.', ', but the code finished successfully.'),
                null,
                $expectedThrow,
                $console,
                $warnings
            );
        }

        if (($payload['status'] ?? '') !== 'ok') {
            $message = $this->scrubPaths((string) ($payload['message'] ?? Lang::t('Nieznany błąd PHP.', 'Unknown PHP error.')), $runDirectory);
            $line = (int) ($payload['line'] ?? 0);
            $class = (string) ($payload['class'] ?? 'Error');

            return $this->failure(
                $class . ': ' . $message . ($line > 0 ? ' (linia ' . $line . ')' : ''),
                null,
                $test['expect'] ?? null,
                $console,
                $warnings
            );
        }

        if (array_key_exists('expectOutput', $test)) {
            $actualOutput = $this->normalizeOutput((string) ($payload['output'] ?? ''));
            $expectedOutput = $this->normalizeOutput((string) $test['expectOutput']);
            $passed = $actualOutput === $expectedOutput;

            return [
                'passed' => $passed,
                'message' => $passed ? Lang::t('Dane wyjściowe są poprawne.', 'The output is correct.') : Lang::t('Dane wyjściowe różnią się od oczekiwanych.', 'The output differs from the expected output.'),
                'actual' => $actualOutput,
                'expected' => $expectedOutput,
                'console' => $console,
                'warnings' => $warnings,
            ];
        }

        $actual = $payload['value'] ?? null;
        if (!array_key_exists('expect', $test)) {
            return [
                'passed' => true,
                'message' => Lang::t('Funkcja wykonała się bez błędu.', 'The function ran without error.'),
                'actual' => $actual,
                'expected' => null,
                'console' => $console,
                'warnings' => $warnings,
            ];
        }

        $expected = $test['expect'];
        $passed = $this->valuesEqual($actual, self::normalizeExpected($expected));

        return [
            'passed' => $passed,
            'message' => $passed
                ? Lang::t('Wynik jest poprawny.', 'The result is correct.')
                : Lang::t('Otrzymano inną wartość niż oczekiwana.', 'A different value than expected was returned.'),
            'actual' => $actual,
            'expected' => $expected,
            'console' => $console,
            'warnings' => $warnings,
        ];
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runOutputTest(array $test, string $code, string $runDirectory, int $timeout): array
    {
        $programPath = $runDirectory . '/program-' . bin2hex(random_bytes(5)) . '.php';
        file_put_contents($programPath, $code);

        $run = Sandbox::runPhp(
            $programPath,
            [],
            (string) ($test['stdin'] ?? ''),
            $timeout,
            $runDirectory
        );

        $console = trim($this->cleanStderr($run['stderr'], $runDirectory));

        if ($run['timedOut']) {
            return $this->failure(
                Lang::t('Przekroczono limit czasu (', 'Time limit exceeded (') . $timeout . ' s).',
                null,
                $test['expect'] ?? null,
                $console,
                []
            );
        }

        if ($run['truncated']) {
            return $this->failure(Lang::t('Program wygenerował zbyt dużo danych wyjściowych.', 'The program produced too much output.'), null, null, $console, []);
        }

        $actual = $this->normalizeOutput($run['stdout']);
        $expected = $this->normalizeOutput((string) ($test['expect'] ?? ''));
        $match = (string) ($test['match'] ?? 'exact');

        $passed = match ($match) {
            'contains' => str_contains($actual, $expected),
            'regex' => @preg_match($expected, $actual) === 1,
            default => $actual === $expected,
        };

        $warnings = [];
        if (trim($run['stderr']) !== '' && $run['exitCode'] === 0) {
            $warnings[] = trim($this->cleanStderr($run['stderr'], $runDirectory));
        }

        if ($run['exitCode'] !== 0 && !$run['timedOut']) {
            return $this->failure(
                Lang::t('Program zakończył się kodem błędu (', 'The program exited with an error code (') . $run['exitCode'] . ').' . ($console !== '' ? "\n" . $console : ''),
                $actual,
                $expected,
                $console,
                $warnings
            );
        }

        return [
            'passed' => $passed,
            'message' => $passed ? Lang::t('Dane wyjściowe są poprawne.', 'The output is correct.') : Lang::t('Program wypisał inny tekst niż oczekiwany.', 'The program printed different text than expected.'),
            'actual' => $actual,
            'expected' => $expected,
            'console' => $console,
            'warnings' => $warnings,
            'match' => $match,
        ];
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function runSourceTest(array $test, string $code): array
    {
        $pattern = (string) ($test['pattern'] ?? '');
        $result = @preg_match($pattern, $code);

        if ($result === false) {
            return $this->failure(Lang::t('Nieprawidłowy wzorzec testu źródłowego.', 'Invalid source test pattern.'), null, $pattern, '', []);
        }

        return [
            'passed' => $result === 1,
            'message' => $result === 1
                ? ((string) ($test['success'] ?? Lang::t('Kod spełnia wymaganie składniowe.', 'The code meets the syntax requirement.')))
                : ((string) ($test['message'] ?? Lang::t('Kod nie spełnia wymagania składniowego.', 'The code does not meet the syntax requirement.'))),
            'actual' => null,
            'expected' => $pattern,
            'console' => '',
            'warnings' => [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function runPlayground(string $code): array
    {
        $code = Sandbox::normalizeCode($code);
        if (strlen($code) > self::MAX_CODE_BYTES) {
            throw new \InvalidArgumentException(Lang::t('Kod jest zbyt długi (limit 30 kB).', 'The code is too long (30 kB limit).'));
        }

        $runDirectory = Sandbox::makeRunDirectory();
        $programPath = $runDirectory . '/playground.php';
        file_put_contents($programPath, $code);

        try {
            $run = Sandbox::runPhp($programPath, [], '', 4, $runDirectory, 131072);
        } finally {
            Sandbox::deleteDirectory($runDirectory);
        }

        return [
            'stdout' => $this->normalizeOutput($run['stdout']),
            'stderr' => trim($this->cleanStderr($run['stderr'], $runDirectory)),
            'exitCode' => $run['exitCode'],
            'timedOut' => $run['timedOut'],
            'truncated' => $run['truncated'],
            'durationMs' => $run['durationMs'],
        ];
    }

    /**
     * @param array<string, mixed> $test
     * @return array<string, mixed>
     */
    private function failure(string $message, mixed $actual = null, mixed $expected = null, string $console = '', array $warnings = []): array
    {
        return [
            'passed' => false,
            'message' => $message,
            'actual' => $actual,
            'expected' => $expected,
            'console' => $console,
            'warnings' => $warnings,
        ];
    }

    private function valuesEqual(mixed $actual, mixed $expected): bool
    {
        if (is_array($actual) && is_array($expected)) {
            if (count($actual) !== count($expected)) {
                return false;
            }

            foreach ($expected as $key => $value) {
                if (!array_key_exists($key, $actual) || !$this->valuesEqual($actual[$key], $value)) {
                    return false;
                }
            }

            return true;
        }

        if (is_float($actual) && is_float($expected)) {
            return abs($actual - $expected) < 0.0000001;
        }

        return $actual === $expected;
    }

    private static function normalizeExpected(mixed $value): mixed
    {
        if (is_array($value)) {
            $normalized = [];
            foreach ($value as $key => $item) {
                $normalized[$key] = self::normalizeExpected($item);
            }
            return $normalized;
        }

        if ($value instanceof \UnitEnum) {
            return [
                '__enum' => $value::class,
                'name' => $value->name,
                'value' => property_exists($value, 'value') ? $value->value : null,
            ];
        }

        return $value;
    }

    private function normalizeOutput(string $output): string
    {
        $output = str_replace(["\r\n", "\r"], "\n", $output);
        return rtrim($output);
    }

    private function cleanOutput(string $output): string
    {
        return trim(str_replace(["\r\n", "\r"], "\n", $output));
    }

    private function cleanStderr(string $stderr, ?string $runDirectory = null): string
    {
        $stderr = preg_replace('/^PHP Warning:\s+PHP Startup:.*(?:\R|$)/mi', '', $stderr) ?? $stderr;
        $stderr = $this->scrubPaths($stderr, $runDirectory);
        return trim(str_replace(["\r\n", "\r"], "\n", $stderr));
    }

    /**
     * Usuwa z komunikatów bezwzględne ścieżki katalogu uruchomienia, żeby nie
     * ujawniać struktury serwera i nie zaśmiecać komunikatów o błędach.
     */
    private function scrubPaths(string $text, ?string $runDirectory = null): string
    {
        if ($runDirectory !== null && $runDirectory !== '') {
            $windows = str_replace('/', '\\', $runDirectory);
            $unix = str_replace('\\', '/', $runDirectory);
            $variants = array_unique([
                $windows . '\\',
                $unix . '/',
                $runDirectory . '/',
                $windows,
                $unix,
                $runDirectory,
            ]);
            $text = str_replace($variants, '', $text);
        }

        $pattern = '~(?:[A-Za-z]:)?[^\s"\'<>]*[\\\\/]runs[\\\\/][0-9]{8}-[0-9]{6}-[a-f0-9]{12}[\\\\/]~i';
        return preg_replace($pattern, '', $text) ?? $text;
    }

    private function cleanStdout(string $stdout): string
    {
        $stdout = str_replace(["\r\n", "\r"], "\n", $stdout);
        $stdout = preg_replace('/\n__PQ_RESULT_.*$/s', '', $stdout) ?? $stdout;
        return trim($stdout);
    }
}
