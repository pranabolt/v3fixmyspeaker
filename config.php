<?php
// config.php — minimal .env loader and optional MySQL connection
// Exposes: $ENVIRONMENT (string), $DB_CONNECTED (bool), $PDO (PDO|null), $DB_LAST_ERROR (string|null)

$__ENV_PATH = __DIR__ . DIRECTORY_SEPARATOR . '.env';

if (!function_exists('fms_str_starts_with')) {
    function fms_str_starts_with($haystack, $needle) {
        return substr($haystack, 0, strlen($needle)) === $needle;
    }
}

if (!function_exists('fms_load_env')) {
    function fms_load_env($path) {
        if (!is_file($path)) return;
        $lines = @file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) return;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || fms_str_starts_with($line, '#')) continue;
            $pos = strpos($line, '=');
            if ($pos === false) continue;
            $key = trim(substr($line, 0, $pos));
            $val = trim(substr($line, $pos + 1));
            $val = trim($val, "\"' ");
            $_ENV[$key] = $val;
            $_SERVER[$key] = $val;
            if (getenv($key) === false) @putenv("$key=$val");
        }
    }
}

fms_load_env($__ENV_PATH);

$ENVIRONMENT = getenv('ENVIRONMENT') ?: ($_ENV['ENVIRONMENT'] ?? 'development');
$DB_HOST = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? '');
$DB_NAME = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? '');
$DB_USER = getenv('DB_USER') ?: ($_ENV['DB_USER'] ?? '');
$DB_PASS = getenv('DB_PASS') ?: ($_ENV['DB_PASS'] ?? '');

$DB_CONNECTED = false;
$DB_LAST_ERROR = null;
$PDO = null;

if ($DB_HOST && $DB_NAME) {
    try {
        $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
        $PDO = new PDO($dsn, $DB_USER, $DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 3,
        ]);
        $PDO->query('SELECT 1');
        $DB_CONNECTED = true;
    } catch (Throwable $e) {
        $DB_CONNECTED = false;
        if ($ENVIRONMENT === 'development') {
            $DB_LAST_ERROR = $e->getMessage();
        }
    }
}
