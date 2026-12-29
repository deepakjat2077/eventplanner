<?php
/**
 * Boots the application: config, session, database, helpers, view engine.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once APP_DIR . '/Database.php';
require_once APP_DIR . '/helpers.php';
require_once APP_DIR . '/Auth.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('EPSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => BASE_PATH === '' ? '/' : BASE_PATH,
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

// Basic hardening headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

/**
 * Render a public view inside the site layout.
 *
 * @param string               $template  file under views/ without .php
 * @param array<string, mixed> $data      variables for the view
 */
function view(string $template, array $data = []): void
{
    $file = VIEW_DIR . '/' . $template . '.php';
    if (!is_file($file)) {
        http_response_code(500);
        exit('View not found: ' . e($template));
    }

    $page = [
        'route'      => $data['route']      ?? '',
        'title'      => $data['title']      ?? setting('meta_title', setting('site_name')),
        'meta_desc'  => $data['meta_desc']  ?? setting('meta_desc'),
        'hero_title' => $data['hero_title'] ?? ($data['title'] ?? ''),
        'hero_crumb' => $data['hero_crumb'] ?? '',
        'hero_image' => $data['hero_image'] ?? '',
        'bare'       => $data['bare']       ?? false,
    ];

    extract($data, EXTR_SKIP);

    ob_start();
    require $file;
    $content = ob_get_clean();

    require VIEW_DIR . '/layout/main.php';
}

/** Render a 404 page. */
function notFound(): never
{
    http_response_code(404);
    view('errors/404', [
        'title'      => 'Page Not Found',
        'hero_title' => 'Page Not Found',
        'route'      => '404',
    ]);
    exit;
}
