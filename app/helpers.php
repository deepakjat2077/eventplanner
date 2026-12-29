<?php
/**
 * Shared helper functions.
 */

declare(strict_types=1);

// ------------------------------------------------------------------ output
function e(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build a site URL from a clean path: url('services') -> /base/services */
function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return BASE_PATH . '/' . $path;
}

function asset(string $path): string
{
    return BASE_PATH . '/assets/' . ltrim($path, '/');
}

/**
 * Image URL with a graceful fallback.
 *
 * When nothing has been uploaded yet, one of four hand-drawn artworks is used
 * instead of a grey box. Passing a $seed (an id, slug or title) keeps the same
 * record on the same artwork and varies it across a grid, so a page with no
 * photographs still looks designed rather than empty.
 */
function img(?string $file, string|int|null $seed = null, string $tone = 'light'): string
{
    if ($file && is_file(UPLOAD_DIR . '/' . $file)) {
        return UPLOAD_URL . '/' . rawurlencode($file);
    }
    return placeholderImage($seed, $tone);
}

/**
 * @param string $tone 'light' for cards on the cream background,
 *                     'dark' for tiles that carry white text over the image.
 */
function placeholderImage(string|int|null $seed = null, string $tone = 'light'): string
{
    $n = $seed === null
        ? 1
        : (abs(is_int($seed) ? $seed : crc32((string) $seed)) % 4) + 1;

    return asset('img/ph/' . ($tone === 'dark' ? 'dk-' : 'ph-') . $n . '.svg');
}

/** Built-in hero artwork, used when a slide has no background image. */
function heroArt(int $index): string
{
    return asset('img/bg/hero-' . (($index % 3) + 1) . '.svg');
}

function redirect(string $path): never
{
    header('Location: ' . (preg_match('#^https?://#', $path) ? $path : url($path)));
    exit;
}

// ----------------------------------------------------------------- strings
/**
 * Make a submitted value safe to store: valid UTF-8, no control characters,
 * trimmed and length-limited. A client that posts broken encoding (it happens)
 * must not be able to break an INSERT.
 */
function cleanText(mixed $value, int $maxChars = 500): string
{
    $s = is_scalar($value) ? (string) $value : '';

    if (!mb_check_encoding($s, 'UTF-8')) {
        $s = mb_convert_encoding($s, 'UTF-8', 'UTF-8');
    }

    // Strip control characters but keep tab, newline and carriage return.
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $s) ?? '';

    return mb_substr(trim($s), 0, $maxChars);
}

function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text) ?? '';
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
    $text = strtolower(preg_replace('~[^-\w]+~', '', $text) ?? '');
    return trim($text, '-') ?: 'item';
}

/** Make a slug unique inside a table. */
function uniqueSlug(string $table, string $slug, ?int $ignoreId = null): string
{
    $base = $slug;
    $i    = 1;
    while (true) {
        $sql    = "SELECT id FROM `$table` WHERE slug = ?" . ($ignoreId ? ' AND id <> ?' : '');
        $params = $ignoreId ? [$slug, $ignoreId] : [$slug];
        if (!Database::one($sql, $params)) {
            return $slug;
        }
        $slug = $base . '-' . (++$i);
    }
}

function excerpt(?string $html, int $words = 24): string
{
    $txt   = trim(preg_replace('/\s+/', ' ', strip_tags((string) $html)) ?? '');
    $parts = explode(' ', $txt);
    return count($parts) <= $words ? $txt : implode(' ', array_slice($parts, 0, $words)) . '…';
}

function fdate(?string $date, string $fmt = 'd M Y'): string
{
    if (!$date || $date === '0000-00-00') {
        return '';
    }
    $ts = strtotime($date);
    return $ts ? date($fmt, $ts) : '';
}

/**
 * Does a column exist? Used so an optional feature (the hero background
 * video) can be added to the database later without breaking the site in
 * the meantime.
 */
function columnExists(string $table, string $column): bool
{
    static $cache = [];
    $key = $table . '.' . $column;

    if (!array_key_exists($key, $cache)) {
        $cache[$key] = (bool) Database::value(
            'SELECT COUNT(*) FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?',
            [$table, $column]
        );
    }
    return $cache[$key];
}

// ---------------------------------------------------------------- settings
function settings(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (Database::all('SELECT skey, svalue FROM settings') as $r) {
            $cache[$r['skey']] = $r['svalue'];
        }
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    return (string) (settings()[$key] ?? $default);
}

// -------------------------------------------------------------------- CSRF
function csrfToken(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrfField(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrfToken()) . '">';
}

function csrfCheck(): void
{
    $sent = (string) ($_POST['_csrf'] ?? '');
    if (!hash_equals($_SESSION['_csrf'] ?? '', $sent)) {
        http_response_code(419);
        exit('Session expired. Please go back, refresh the page and try again.');
    }
}

// ------------------------------------------------------------------- flash
function flash(string $msg, string $type = 'success'): void
{
    $_SESSION['_flash'][] = ['msg' => $msg, 'type' => $type];
}

function takeFlash(): array
{
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

// ------------------------------------------------------------------ upload
/**
 * Validate and store one uploaded image. Returns the stored filename,
 * or null when nothing was uploaded. Throws RuntimeException on a bad file.
 */
function uploadImage(string $field, ?string $previous = null): ?string
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $f = $_FILES[$field];

    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed (error code ' . $f['error'] . ').');
    }
    if ($f['size'] > MAX_UPLOAD_BYTES) {
        throw new RuntimeException('Image is larger than ' . (int) (MAX_UPLOAD_BYTES / 1048576) . ' MB.');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']) ?: '';
    if (!isset($allowed[$mime]) || getimagesize($f['tmp_name']) === false) {
        throw new RuntimeException('Only JPG, PNG, WEBP or GIF images are allowed.');
    }

    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0775, true) && !is_dir(UPLOAD_DIR)) {
        throw new RuntimeException('Upload folder is not writable: assets/uploads');
    }

    $name = date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $name)) {
        throw new RuntimeException('Could not save the uploaded file.');
    }

    if ($previous) {
        deleteUpload($previous);
    }

    return $name;
}

function deleteUpload(?string $file): void
{
    if (!$file) {
        return;
    }
    $file = basename($file);
    $path = UPLOAD_DIR . '/' . $file;
    if (is_file($path)) {
        @unlink($path);
    }
}

// ----------------------------------------------------------------- display
function stars(int $rating): string
{
    $out = '';
    for ($i = 1; $i <= 5; $i++) {
        $out .= '<span class="star' . ($i <= $rating ? ' is-on' : '') . '">&#9733;</span>';
    }
    return $out;
}

function whatsappLink(string $text = ''): string
{
    $num = preg_replace('/\D+/', '', setting('whatsapp')) ?? '';
    return 'https://wa.me/' . $num . ($text ? '?text=' . rawurlencode($text) : '');
}

function phoneLink(): string
{
    return 'tel:' . (preg_replace('/[^\d+]/', '', setting('phone')) ?? '');
}

function isActive(string $route, string $current): string
{
    return $route === $current ? ' class="is-active"' : '';
}

/** Icon set used by services (inline SVG, no icon font needed). */
function serviceIcon(?string $key): string
{
    $icons = [
        'rings'     => '<circle cx="9" cy="15" r="6"/><circle cx="15" cy="15" r="6"/><path d="M12 3l2 4h-4z"/>',
        'palm'      => '<path d="M12 21V11"/><path d="M12 11c0-4-4-6-8-4 3-3 7-3 8 1 1-4 5-4 8-1-4-2-8 0-8 4z"/>',
        'flower'    => '<circle cx="12" cy="12" r="2.5"/><path d="M12 9.5V4m0 16v-5.5M9.5 12H4m16 0h-5.5"/>',
        'guests'    => '<circle cx="9" cy="8" r="3"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><path d="M16 11a3 3 0 100-6"/><path d="M18 20c0-2.2-.9-4.2-2.3-5.6"/>',
        'dining'    => '<path d="M6 3v8a3 3 0 006 0V3"/><path d="M9 11v10"/><path d="M17 3c-1.5 2-2 4-2 7h4c0-3-.5-5-2-7z"/><path d="M17 10v11"/>',
        'music'     => '<circle cx="7" cy="18" r="3"/><circle cx="18" cy="15" r="3"/><path d="M10 18V7l11-3v11"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2"/><path d="M3 13h18"/>',
        'camera'    => '<rect x="3" y="7" width="18" height="13" rx="3"/><circle cx="12" cy="13.5" r="3.5"/><path d="M9 7l1.5-3h3L15 7"/>',
    ];
    $path = $icons[$key ?? ''] ?? $icons['flower'];
    return '<svg class="svc-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
         . 'stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
         . $path . '</svg>';
}

// -------------------------------------------------------------- pagination
function paginate(int $total, int $perPage, int $page, string $basePath): string
{
    $pages = (int) ceil($total / max(1, $perPage));
    if ($pages < 2) {
        return '';
    }
    $out = '<nav class="pager" aria-label="Pagination">';
    for ($i = 1; $i <= $pages; $i++) {
        $cls  = $i === $page ? ' class="is-current"' : '';
        $href = $i === 1 ? url($basePath) : url($basePath) . '?page=' . $i;
        $out .= '<a' . $cls . ' href="' . e($href) . '">' . $i . '</a>';
    }
    return $out . '</nav>';
}
