<?php
/**
 * Application configuration.
 *
 * No credentials are written in this file, so it is safe to keep in git.
 * Values are resolved in this order:
 *
 *   1. config/config.local.php  — optional, git-ignored, for one machine
 *   2. environment variables    — how a hosted server (Render, Docker, cPanel
 *                                 with env support) supplies them
 *   3. the XAMPP defaults below — so a fresh clone just runs
 */

declare(strict_types=1);

// ------------------------------------------------- 1. local override, if any
// It may define any of the constants below; whatever it defines wins, because
// a constant cannot be redefined once set.
$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    require_once $localConfig;
}

/** Read an environment variable, falling back to a default. */
function config_env(string $key, string $default = ''): string
{
    $value = getenv($key);
    if ($value === false || $value === '') {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? $default;
    }
    return (string) $value;
}

// ---------------------------------------------------------------- database
defined('DB_HOST')    || define('DB_HOST',    config_env('DB_HOST', '127.0.0.1'));
defined('DB_NAME')    || define('DB_NAME',    config_env('DB_NAME', 'eventplanner'));
defined('DB_USER')    || define('DB_USER',    config_env('DB_USER', 'root'));
defined('DB_PASS')    || define('DB_PASS',    config_env('DB_PASS', ''));
defined('DB_PORT')    || define('DB_PORT',    config_env('DB_PORT', '3306'));
defined('DB_CHARSET') || define('DB_CHARSET', config_env('DB_CHARSET', 'utf8mb4'));

// TLS for the database connection. Off for a local XAMPP socket; managed
// providers require it. DB_SSL_CA is a path to the provider's CA file.
defined('DB_SSL') || define(
    'DB_SSL',
    filter_var(config_env('DB_SSL', 'false'), FILTER_VALIDATE_BOOL)
);
defined('DB_SSL_CA') || define('DB_SSL_CA', config_env('DB_SSL_CA', ''));

// ------------------------------------------------------------------- debug
// Defaults to off; set APP_DEBUG=true locally to see errors on screen.
defined('APP_DEBUG') || define(
    'APP_DEBUG',
    filter_var(config_env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL)
);

// ------------------------------------------------- base path auto-detection
// Works whether the site lives at the domain root or in a sub-folder
// such as http://localhost/eventplanner/
//
// The application folder is compared against the document root, which is
// reliable under Apache, Nginx and PHP's built-in server alike. SCRIPT_NAME
// is only a fallback, because the built-in server rewrites it.
$appDir  = str_replace('\\', '/', (string) realpath(dirname(__DIR__)));
$docRoot = str_replace('\\', '/', (string) realpath((string) ($_SERVER['DOCUMENT_ROOT'] ?? '')));

if ($docRoot !== '' && $appDir !== '' && str_starts_with($appDir . '/', $docRoot . '/')) {
    $basePath = rtrim(substr($appDir, strlen($docRoot)), '/');
} else {
    $basePath = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
}

define('BASE_PATH', $basePath === '/' ? '' : $basePath);

// Behind a proxy (Render, Cloudflare) the TLS terminates upstream, so trust
// the forwarded scheme when it is present.
$forwarded = (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '');
$scheme = $forwarded !== ''
    ? $forwarded
    : ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http');
define('BASE_URL', $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . BASE_PATH);

// ------------------------------------------------------------------- paths
define('ROOT_DIR',    dirname(__DIR__));
define('APP_DIR',     ROOT_DIR . '/app');
define('VIEW_DIR',    ROOT_DIR . '/views');
define('UPLOAD_DIR',  ROOT_DIR . '/assets/uploads');
define('UPLOAD_URL',  BASE_PATH . '/assets/uploads');

// ------------------------------------------------------------------ upload
define('MAX_UPLOAD_BYTES', 4 * 1024 * 1024); // 4 MB

// ------------------------------------------------------------------ errors
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

date_default_timezone_set(config_env('APP_TIMEZONE', 'Asia/Kolkata'));
