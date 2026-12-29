<?php
/**
 * Router for PHP's built-in web server, so the site can be run without
 * Apache:
 *
 *     php -S localhost:8000 server.php
 *
 * Apache does not use this file — it uses .htaccess.
 */

declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$file = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, rawurldecode($path));

// Serve real files (css, js, images, uploads) directly.
if ($path !== '/' && is_file($file) && !str_ends_with($file, '.php')) {
    return false;
}

require __DIR__ . '/index.php';
