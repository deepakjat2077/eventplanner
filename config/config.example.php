<?php
/**
 * Application configuration.
 * Copy this file to config/config.php and edit the credentials below.
 * config.php is git-ignored so a live password never lands in the repo.
 */

declare(strict_types=1);

// ---------------------------------------------------------------- database
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'eventplanner');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ------------------------------------------------------------------- debug
// Set to false on the live server.
define('APP_DEBUG', false);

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

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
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

date_default_timezone_set('Asia/Kolkata');
