<?php

declare(strict_types=1);

/**
 * PHPQuest bootstrap.
 *
 * A deliberately tiny, dependency-free application layer. The public site is a
 * single-page app and the API is served by public/api.php.
 */

define('PQ_ROOT', dirname(__DIR__));
define('PQ_APP', PQ_ROOT . '/app');
define('PQ_CONTENT', PQ_ROOT . '/content');
define('PQ_STORAGE', PQ_ROOT . '/storage');
define('PQ_RUNS', PQ_STORAGE . '/runs');
define('PQ_LOGS', PQ_STORAGE . '/logs');

foreach ([PQ_STORAGE, PQ_RUNS, PQ_LOGS] as $directory) {
    if (!is_dir($directory)) {
        @mkdir($directory, 0775, true);
    }
}

date_default_timezone_set('Europe/Warsaw');
mb_internal_encoding('UTF-8');

$isCli = PHP_SAPI === 'cli';
ini_set('display_errors', $isCli ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', PQ_LOGS . '/php-error.log');
error_reporting(E_ALL);

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = substr($class, strlen($prefix));
    $path = PQ_APP . '/' . str_replace('\\', '/', $relative) . '.php';

    if (is_file($path)) {
        require $path;
    }
});
