<?php

declare(strict_types=1);

namespace App;

/**
 * Runs learner code in a short-lived PHP process.
 *
 * This is a local learning sandbox, not a hardened multi-tenant execution
 * platform. It combines a private php.ini, open_basedir, disabled network and
 * process functions, memory/time limits, and output caps. For a public
 * deployment, replace this with containers / a dedicated judge service.
 */
final class Sandbox
{
    private const DISABLED_FUNCTIONS = [
        'exec',
        'shell_exec',
        'system',
        'passthru',
        'popen',
        'proc_open',
        'proc_close',
        'proc_get_status',
        'proc_terminate',
        'pcntl_exec',
        'pcntl_fork',
        'pcntl_signal',
        'posix_kill',
        'posix_setuid',
        'curl_init',
        'curl_exec',
        'curl_multi_exec',
        'fsockopen',
        'pfsockopen',
        'stream_socket_client',
        'stream_socket_server',
        'socket_create',
        'socket_connect',
        'socket_listen',
        'mail',
        'dl',
        'putenv',
        'apache_setenv',
        'error_log',
        'set_time_limit',
        'ini_alter',
        'ini_restore',
    ];

    /**
     * @return array{stdout:string,stderr:string,exitCode:int,timedOut:bool,truncated:bool,durationMs:int,command:string}
     */
    public static function runPhp(
        string $script,
        array $arguments = [],
        string $stdin = '',
        int $timeoutSeconds = 3,
        ?string $workingDirectory = null,
        int $maxBytes = 98304
    ): array {
        $workingDirectory ??= dirname($script);
        $ini = self::writeIni($workingDirectory, $timeoutSeconds);

        $command = [
            PHP_BINARY,
            '-c',
            $ini,
            '-d',
            'open_basedir=' . $workingDirectory,
            '-d',
            'disable_functions=' . implode(',', self::DISABLED_FUNCTIONS),
            '-d',
            'include_path=' . $workingDirectory,
            $script,
            ...$arguments,
        ];

        $environment = [
            'SystemRoot' => (string) (getenv('SystemRoot') ?: 'C:\\Windows'),
            'WINDIR' => (string) (getenv('WINDIR') ?: 'C:\\Windows'),
            'TEMP' => $workingDirectory,
            'TMP' => $workingDirectory,
            'TMPDIR' => $workingDirectory,
            'USERPROFILE' => (string) (getenv('USERPROFILE') ?: $workingDirectory),
            'PATH' => (string) (getenv('PATH') ?: ''),
            'COMSPEC' => (string) (getenv('COMSPEC') ?: 'C:\\Windows\\System32\\cmd.exe'),
            'PATHEXT' => '.COM;.EXE;.BAT;.CMD',
            'LANG' => 'pl_PL.UTF-8',
        ];

        // Wyjście trafia do plików, nie do potoków. Na Windows odczyt
        // nieblokujący z potoku proc_open potrafi zawiesić proces nadrzędny
        // na programie, który nic nie wypisuje (np. pętli nieskończonej),
        // przez co limit czasu nigdy by nie zadziałał.
        $token = bin2hex(random_bytes(6));
        $stdinPath = $workingDirectory . '/stdin-' . $token . '.txt';
        $stdoutPath = $workingDirectory . '/stdout-' . $token . '.txt';
        $stderrPath = $workingDirectory . '/stderr-' . $token . '.txt';
        file_put_contents($stdinPath, $stdin);

        $descriptorSpec = [
            0 => ['file', $stdinPath, 'r'],
            1 => ['file', $stdoutPath, 'w'],
            2 => ['file', $stderrPath, 'w'],
        ];

        $process = @proc_open($command, $descriptorSpec, $pipes, $workingDirectory, $environment, ['bypass_shell' => true]);

        if (!is_resource($process)) {
            @unlink($stdinPath);
            @unlink($stdoutPath);
            @unlink($stderrPath);

            return [
                'stdout' => '',
                'stderr' => Lang::t('Nie udało się uruchomić procesu PHP.', 'Failed to start the PHP process.'),
                'exitCode' => -1,
                'timedOut' => false,
                'truncated' => false,
                'durationMs' => 0,
                'command' => '',
            ];
        }

        $started = microtime(true);
        $timedOut = false;
        $truncated = false;
        $exitCode = -1;

        while (true) {
            $status = proc_get_status($process);

            if (!$status['running']) {
                $exitCode = (int) $status['exitcode'];
                break;
            }

            clearstatcache(true, $stdoutPath);
            clearstatcache(true, $stderrPath);
            $produced = (int) @filesize($stdoutPath) + (int) @filesize($stderrPath);

            if ($produced > $maxBytes) {
                $truncated = true;
                self::terminateProcess($process);
                break;
            }

            if ((microtime(true) - $started) > $timeoutSeconds) {
                $timedOut = true;
                self::terminateProcess($process);
                break;
            }

            usleep(10000);
        }

        $closeCode = @proc_close($process);
        if ($exitCode === -1 && is_int($closeCode)) {
            $exitCode = $closeCode;
        }

        $stdout = (string) @file_get_contents($stdoutPath, false, null, 0, $maxBytes + 1);
        $stderr = (string) @file_get_contents($stderrPath, false, null, 0, $maxBytes + 1);

        if (strlen($stdout) + strlen($stderr) > $maxBytes) {
            $truncated = true;
            $stdout = mb_strcut($stdout, 0, $maxBytes, 'UTF-8');
            $stderr = mb_strcut($stderr, 0, max(0, $maxBytes - strlen($stdout)), 'UTF-8');
        }

        @unlink($stdinPath);
        @unlink($stdoutPath);
        @unlink($stderrPath);

        return [
            'stdout' => $stdout,
            'stderr' => $stderr,
            'exitCode' => $exitCode,
            'timedOut' => $timedOut,
            'truncated' => $truncated,
            'durationMs' => (int) round((microtime(true) - $started) * 1000),
            'command' => implode(' ', array_map(static fn (string $part): string => str_contains($part, ' ') ? '"' . $part . '"' : $part, $command)),
        ];
    }

    /**
     * Kończy proces potomny i czeka, aż faktycznie zniknie. Na Windows
     * proc_terminate bywa niewystarczające, więc używamy taskkill jako
     * awaryjnego mechanizmu.
     */
    private static function terminateProcess($process): void
    {
        @proc_terminate($process);

        $status = @proc_get_status($process);
        $deadline = microtime(true) + 1.5;
        while (!empty($status['running']) && microtime(true) < $deadline) {
            usleep(20000);
            $status = @proc_get_status($process);
        }

        if (empty($status['running'])) {
            return;
        }

        $pid = (int) ($status['pid'] ?? 0);
        if ($pid <= 0) {
            return;
        }

        if (PHP_OS_FAMILY === 'Windows' && function_exists('exec')) {
            @exec('taskkill /F /T /PID ' . $pid . ' 2>NUL');
        } elseif (function_exists('posix_kill')) {
            @posix_kill($pid, 9);
        }
    }

    public static function makeRunDirectory(): string
    {
        self::pruneStaleRuns();

        $directory = PQ_RUNS . '/' . date('Ymd-His') . '-' . bin2hex(random_bytes(6));
        if (!@mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException(Lang::t('Nie można utworzyć katalogu roboczego.', 'Cannot create the working directory.'));
        }

        return $directory;
    }

    /**
     * Usuwa katalogi pozostałe po przerwanych uruchomieniach. Katalogi
     * aktywne są świeże, więc próg dwóch godzin jest bezpieczny.
     */
    private static function pruneStaleRuns(): void
    {
        $items = @scandir(PQ_RUNS) ?: [];
        $threshold = time() - 7200;

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }

            $path = PQ_RUNS . '/' . $item;
            if (is_dir($path) && (int) @filemtime($path) < $threshold) {
                self::deleteDirectory($path);
            }
        }
    }

    public static function deleteDirectory(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        $items = @scandir($directory) ?: [];
        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $path = $directory . DIRECTORY_SEPARATOR . $item;
            if (is_dir($path) && !is_link($path)) {
                self::deleteDirectory($path);
            } else {
                @unlink($path);
            }
        }

        @rmdir($directory);
    }

    public static function writeIni(string $directory, int $timeoutSeconds): string
    {
        $extensionDir = (string) ini_get('extension_dir');
        $extensions = [];

        foreach (['pdo_sqlite', 'sqlite3', 'mbstring', 'openssl', 'fileinfo'] as $extension) {
            $candidates = [
                $extensionDir . DIRECTORY_SEPARATOR . 'php_' . $extension . '.dll',
                $extensionDir . DIRECTORY_SEPARATOR . $extension . '.dll',
                $extensionDir . DIRECTORY_SEPARATOR . 'php_' . $extension . '.so',
                $extensionDir . DIRECTORY_SEPARATOR . $extension . '.so',
            ];
            foreach ($candidates as $candidate) {
                if (is_file($candidate)) {
                    $extensions[] = $extension;
                    break;
                }
            }
        }

        $lines = [
            '; PHPQuest sandbox — generated per run',
            'extension_dir="' . str_replace('"', '\\"', $extensionDir) . '"',
        ];

        foreach (array_unique($extensions) as $extension) {
            $lines[] = 'extension=' . $extension;
        }

        $lines = array_merge($lines, [
            'date.timezone=Europe/Warsaw',
            'default_charset=UTF-8',
            'display_errors=stderr',
            'display_startup_errors=0',
            'log_errors=0',
            'html_errors=0',
            'error_reporting=E_ALL',
            'memory_limit=128M',
            'max_execution_time=' . max(1, $timeoutSeconds + 1),
            'max_input_time=10',
            'post_max_size=2M',
            'upload_max_filesize=1M',
            'session.save_path="' . str_replace('"', '\\"', $directory) . '"',
            'sys_temp_dir="' . str_replace('"', '\\"', $directory) . '"',
            'output_buffering=0',
            'implicit_flush=0',
            'allow_url_fopen=0',
            'allow_url_include=0',
            'expose_php=0',
            'opcache.enable=0',
        ]);

        $path = $directory . '/php-sandbox.ini';
        file_put_contents($path, implode(PHP_EOL, $lines) . PHP_EOL);

        return $path;
    }

    public static function normalizeCode(string $code): string
    {
        $code = str_replace(["\r\n", "\r"], "\n", $code);
        $code = preg_replace('/^\xEF\xBB\xBF/', '', $code) ?? $code;

        if (!str_contains($code, '<?')) {
            $code = "<?php\n" . ltrim($code);
        }

        return $code;
    }
}
