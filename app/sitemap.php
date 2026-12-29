<?php
/**
 * Dynamic XML sitemap served at /sitemap.xml
 */

declare(strict_types=1);

// Direct access is not allowed — this file is included by index.php.
if (!defined("APP_DIR")) { http_response_code(404); exit("Not found"); }

header('Content-Type: application/xml; charset=utf-8');

$urls = [
    ['loc' => url(''),             'pri' => '1.0'],
    ['loc' => url('about'),        'pri' => '0.8'],
    ['loc' => url('services'),     'pri' => '0.9'],
    ['loc' => url('portfolio'),    'pri' => '0.9'],
    ['loc' => url('gallery'),      'pri' => '0.7'],
    ['loc' => url('testimonials'), 'pri' => '0.6'],
    ['loc' => url('blog'),         'pri' => '0.8'],
    ['loc' => url('faq'),          'pri' => '0.5'],
    ['loc' => url('contact'),      'pri' => '0.8'],
];

foreach (Database::all('SELECT slug FROM services WHERE status = 1') as $r) {
    $urls[] = ['loc' => url('services/' . $r['slug']), 'pri' => '0.7'];
}
foreach (Database::all('SELECT slug FROM portfolios WHERE status = 1') as $r) {
    $urls[] = ['loc' => url('portfolio/' . $r['slug']), 'pri' => '0.7'];
}
foreach (Database::all('SELECT slug, published_at FROM posts WHERE status = 1') as $r) {
    $urls[] = ['loc' => url('blog/' . $r['slug']), 'pri' => '0.6', 'mod' => $r['published_at']];
}

$host = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http')
      . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . e($host . $u['loc']) . "</loc>\n";
    if (!empty($u['mod'])) {
        echo '    <lastmod>' . e($u['mod']) . "</lastmod>\n";
    }
    echo '    <priority>' . $u['pri'] . "</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
