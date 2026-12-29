<?php
/**
 * Admin area router. Reached from the front controller for any /admin/... URL.
 * $seg holds the URL segments, with $seg[0] === 'admin'.
 *
 * @var array $seg
 */

declare(strict_types=1);

// Direct access is not allowed — this file is included by index.php.
if (!defined('APP_DIR')) {
    http_response_code(404);
    exit('Not found');
}

require __DIR__ . '/modules.php';

const ADMIN_PER_PAGE = 20;
const ALLOWED_HTML   = '<p><br><strong><b><em><i><u><h2><h3><h4><ul><ol><li><a><blockquote><hr><img><table><thead><tbody><tr><th><td>';

$MODULES = adminModules();
$action  = $seg[1] ?? '';
$isPost  = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

/* --------------------------------------------------------------- rendering */
function adminView(string $template, array $data = []): void
{
    $file = __DIR__ . '/views/' . $template . '.php';
    if (!is_file($file)) {
        exit('Admin view missing: ' . e($template));
    }

    $adm = [
        'title'  => $data['title'] ?? 'Dashboard',
        'active' => $data['active'] ?? '',
        'bare'   => $data['bare'] ?? false,
    ];

    extract($data, EXTR_SKIP);

    ob_start();
    require $file;
    $content = ob_get_clean();

    if ($adm['bare']) {
        echo $content;
        return;
    }
    require __DIR__ . '/views/layout.php';
}

/* ------------------------------------------------------- field value reader */
/**
 * Build the row to save from the posted form, for one module.
 *
 * @return array{0: array<string,mixed>, 1: string[]} [row, errors]
 */
function readFields(array $module, array $existing = []): array
{
    $row    = [];
    $errors = [];
    $isNew  = $existing === [];

    foreach ($module['fields'] as $f) {
        $name = $f['name'];
        $type = $f['type'];
        $raw  = $_POST[$name] ?? null;

        switch ($type) {

            case 'switch':
                $row[$name] = isset($_POST[$name]) ? 1 : 0;
                break;

            case 'number':
                $row[$name] = (int) ($raw ?? ($f['default'] ?? 0));
                break;

            case 'date':
                $v = cleanText($raw, 10);
                $row[$name] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : null;
                break;

            case 'html':
                $v = cleanText($raw, 200000);
                $row[$name] = $v === '' ? null : strip_tags($v, ALLOWED_HTML);
                break;

            case 'image':
                try {
                    $new = uploadImage($name, $existing[$name] ?? null);
                } catch (RuntimeException $e) {
                    $errors[] = $f['label'] . ': ' . $e->getMessage();
                    break;
                }
                if ($new !== null) {
                    $row[$name] = $new;
                } elseif (!empty($_POST['__remove_' . $name])) {
                    deleteUpload($existing[$name] ?? null);
                    $row[$name] = null;
                }
                if (!empty($f['required_on_create']) && $isNew && empty($row[$name])) {
                    $errors[] = $f['label'] . ' is required.';
                }
                break;

            case 'password':
                $v = (string) ($raw ?? '');
                if ($v !== '') {
                    if (strlen($v) < 8) {
                        $errors[] = 'Password must be at least 8 characters.';
                    } else {
                        $row[$name] = password_hash($v, PASSWORD_DEFAULT);
                    }
                } elseif ($isNew) {
                    $errors[] = 'Password is required for a new user.';
                }
                break;

            case 'select':
                $v = cleanText($raw, 190);
                $row[$name] = $v === '' ? null : $v;
                break;

            default: // text, textarea
                $v = cleanText($raw, $type === 'textarea' ? 20000 : 190);
                if (!empty($f['required']) && $v === '') {
                    $errors[] = $f['label'] . ' is required.';
                }
                $row[$name] = $v === '' ? null : $v;
        }
    }

    // Email uniqueness for the admins module
    if (($module['table'] ?? '') === 'admins' && !empty($row['email'])) {
        $row['email'] = mb_strtolower($row['email']);
        if (!filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        } else {
            $clash = Database::one('SELECT id FROM admins WHERE email = ? AND id <> ?',
                [$row['email'], (int) ($existing['id'] ?? 0)]);
            if ($clash) {
                $errors[] = 'Another user already uses that email address.';
            }
        }
    }

    return [$row, $errors];
}

/* ===================================================================== auth */

if ($action === 'login') {
    if (Auth::check()) {
        redirect('admin');
    }

    $error = null;
    if ($isPost) {
        csrfCheck();
        $wait = Auth::lockedFor();
        if ($wait > 0) {
            $error = 'Too many failed attempts. Try again in ' . ceil($wait / 60) . ' minute(s).';
        } elseif (Auth::attempt((string) ($_POST['email'] ?? ''), (string) ($_POST['password'] ?? ''))) {
            $to = $_SESSION['_intended'] ?? '';
            unset($_SESSION['_intended']);
            redirect($to !== '' ? $to : 'admin');
        } else {
            $error = 'Those details did not match. Please try again.';
        }
    }

    adminView('login', ['bare' => true, 'title' => 'Sign in', 'error' => $error]);
    exit;
}

if ($action === 'logout') {
    Auth::logout();
    flash('You have been signed out.');
    redirect('admin/login');
}

Auth::require();

/* ================================================================ dashboard */

if ($action === '') {
    $counts = [];
    foreach (['services', 'portfolios', 'galleries', 'testimonials', 'posts', 'team', 'faqs'] as $t) {
        $counts[$t] = (int) Database::value("SELECT COUNT(*) FROM `$t`");
    }

    adminView('dashboard', [
        'title'   => 'Dashboard',
        'active'  => 'dashboard',
        'counts'  => $counts,
        'newEnq'  => (int) Database::value("SELECT COUNT(*) FROM enquiries WHERE status = 'new'"),
        'allEnq'  => (int) Database::value('SELECT COUNT(*) FROM enquiries'),
        'subs'    => (int) Database::value('SELECT COUNT(*) FROM subscribers'),
        'recent'  => Database::all('SELECT * FROM enquiries ORDER BY id DESC LIMIT 8'),
        'byMonth' => Database::all(
            "SELECT DATE_FORMAT(created_at,'%Y-%m') AS m, COUNT(*) AS c
             FROM enquiries GROUP BY m ORDER BY m DESC LIMIT 6"
        ),
    ]);
    exit;
}

/* ================================================================ enquiries */

if ($action === 'enquiries') {
    $sub = $seg[2] ?? '';

    if ($sub === 'view') {
        $enq = Database::one('SELECT * FROM enquiries WHERE id = ?', [(int) ($seg[3] ?? 0)]);
        if (!$enq) {
            flash('That enquiry no longer exists.', 'error');
            redirect('admin/enquiries');
        }
        adminView('enquiry-view', [
            'title'  => 'Enquiry from ' . $enq['name'],
            'active' => 'enquiries',
            'enq'    => $enq,
        ]);
        exit;
    }

    if ($sub === 'status' && $isPost) {
        csrfCheck();
        $allowed = ['new', 'contacted', 'booked', 'closed'];
        $st      = (string) ($_POST['status'] ?? '');
        if (in_array($st, $allowed, true)) {
            Database::update('enquiries', ['status' => $st], (int) ($seg[3] ?? 0));
            flash('Enquiry marked as ' . $st . '.');
        }
        redirect('admin/enquiries/view/' . (int) ($seg[3] ?? 0));
    }

    if ($sub === 'delete' && $isPost) {
        csrfCheck();
        Database::delete('enquiries', (int) ($seg[3] ?? 0));
        flash('Enquiry deleted.');
        redirect('admin/enquiries');
    }

    if ($sub === 'export') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="enquiries-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel reads UTF-8 correctly
        fputcsv($out, ['ID', 'Received', 'Name', 'Phone', 'Email', 'Event', 'Event date',
                       'City', 'Budget', 'Status', 'Message']);
        foreach (Database::all('SELECT * FROM enquiries ORDER BY id DESC') as $r) {
            fputcsv($out, [$r['id'], $r['created_at'], $r['name'], $r['phone'], $r['email'],
                           $r['event_type'], $r['event_date'], $r['city'], $r['budget'],
                           $r['status'], $r['message']]);
        }
        fclose($out);
        exit;
    }

    $filter = (string) ($_GET['status'] ?? '');
    $q      = cleanText($_GET['q'] ?? '', 80);
    $page   = max(1, (int) ($_GET['page'] ?? 1));

    $where  = [];
    $params = [];
    if (in_array($filter, ['new', 'contacted', 'booked', 'closed'], true)) {
        $where[]  = 'status = ?';
        $params[] = $filter;
    }
    if ($q !== '') {
        $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR city LIKE ?)';
        $like    = '%' . $q . '%';
        $params  = array_merge($params, [$like, $like, $like, $like]);
    }
    $sqlWhere = $where ? ' WHERE ' . implode(' AND ', $where) : '';

    $total = (int) Database::value('SELECT COUNT(*) FROM enquiries' . $sqlWhere, $params);
    $rows  = Database::all(
        'SELECT * FROM enquiries' . $sqlWhere . ' ORDER BY id DESC LIMIT ' . ADMIN_PER_PAGE
        . ' OFFSET ' . (($page - 1) * ADMIN_PER_PAGE),
        $params
    );

    adminView('enquiries', [
        'title'  => 'Enquiries',
        'active' => 'enquiries',
        'rows'   => $rows,
        'total'  => $total,
        'page'   => $page,
        'pages'  => (int) ceil($total / ADMIN_PER_PAGE),
        'filter' => $filter,
        'q'      => $q,
    ]);
    exit;
}

/* ================================================================= settings */

if ($action === 'settings') {
    Auth::requireSuper();

    $groups = [
        'Business identity' => [
            'site_name'    => ['Site / business name', 'text'],
            'site_tagline' => ['Tagline under the logo', 'text'],
            'hero_eyebrow' => ['Small label above the hero heading', 'text'],
            'about_short'  => ['Short "about us" paragraph', 'textarea'],
            'footer_about' => ['Footer tagline', 'textarea'],
        ],
        'Contact details' => [
            'phone'     => ['Primary phone', 'text'],
            'phone_alt' => ['Secondary phone', 'text'],
            'whatsapp'  => ['WhatsApp number with country code, digits only', 'text'],
            'email'     => ['Email address (enquiry alerts are sent here)', 'text'],
            'address'   => ['Studio address', 'textarea'],
            'map_embed' => ['Google Maps embed URL', 'text'],
        ],
        'Social profiles' => [
            'facebook'  => ['Facebook URL', 'text'],
            'instagram' => ['Instagram URL', 'text'],
            'linkedin'  => ['LinkedIn URL', 'text'],
            'youtube'   => ['YouTube URL', 'text'],
        ],
        'Home page counters' => [
            'stat_events' => ['Events delivered', 'text'],
            'stat_years'  => ['Years in business', 'text'],
            'stat_cities' => ['Cities & destinations', 'text'],
            'stat_rating' => ['Average rating', 'text'],
        ],
        'SEO defaults' => [
            'meta_title' => ['Default page title', 'text'],
            'meta_desc'  => ['Default meta description', 'textarea'],
        ],
    ];

    if ($isPost) {
        csrfCheck();
        $stmt = Database::pdo()->prepare(
            'INSERT INTO settings (skey, svalue) VALUES (?, ?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)'
        );
        foreach ($groups as $fields) {
            foreach ($fields as $key => $meta) {
                // Only touch keys the form actually submitted, so a partial
                // POST can never blank out the rest of the settings.
                if (!array_key_exists($key, $_POST)) {
                    continue;
                }
                $stmt->execute([$key, cleanText($_POST[$key], 2000)]);
            }
        }
        flash('Settings saved.');
        redirect('admin/settings');
    }

    adminView('settings', [
        'title'  => 'Site Settings',
        'active' => 'settings',
        'groups' => $groups,
        'values' => settings(),
    ]);
    exit;
}

/* ================================================================== profile */

if ($action === 'profile') {
    $me = Database::one('SELECT * FROM admins WHERE id = ?', [(int) Auth::user()['id']]);

    if ($isPost) {
        csrfCheck();
        $name = cleanText($_POST['name'] ?? '', 120);
        $cur  = (string) ($_POST['current_password'] ?? '');
        $new  = (string) ($_POST['new_password'] ?? '');
        $errs = [];

        if ($name === '') {
            $errs[] = 'Name is required.';
        }
        if ($new !== '') {
            if (!password_verify($cur, $me['password'])) {
                $errs[] = 'Your current password is not correct.';
            } elseif (strlen($new) < 8) {
                $errs[] = 'The new password must be at least 8 characters.';
            }
        }

        if ($errs) {
            foreach ($errs as $er) {
                flash($er, 'error');
            }
        } else {
            $upd = ['name' => $name];
            if ($new !== '') {
                $upd['password'] = password_hash($new, PASSWORD_DEFAULT);
            }
            Database::update('admins', $upd, (int) $me['id']);
            $_SESSION['admin']['name'] = $name;
            flash('Profile updated.');
        }
        redirect('admin/profile');
    }

    adminView('profile', ['title' => 'My Profile', 'active' => 'profile', 'me' => $me]);
    exit;
}

/* ============================================= portfolio image management */

if ($action === 'portfolios' && ($seg[2] ?? '') === 'images') {

    // /admin/portfolios/images/delete/{imageId}
    if (($seg[3] ?? '') === 'delete' && $isPost) {
        csrfCheck();
        $imgId = (int) ($seg[4] ?? 0);
        $img   = Database::one('SELECT * FROM portfolio_images WHERE id = ?', [$imgId]);
        if ($img) {
            deleteUpload($img['image']);
            Database::delete('portfolio_images', $imgId);
            flash('Photo removed.');
            redirect('admin/portfolios/images/' . (int) $img['portfolio_id']);
        }
        redirect('admin/portfolios');
    }

    $pid  = (int) ($seg[3] ?? 0);
    $item = Database::one('SELECT * FROM portfolios WHERE id = ?', [$pid]);

    if (!$item) {
        flash('That project no longer exists.', 'error');
        redirect('admin/portfolios');
    }

    if ($isPost) {
        csrfCheck();
        $added = 0;
        $files = $_FILES['images'] ?? null;

        if ($files && is_array($files['name'])) {
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $_FILES['__one'] = [
                    'name'     => $files['name'][$i],
                    'type'     => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error'    => $files['error'][$i],
                    'size'     => $files['size'][$i],
                ];
                try {
                    $stored = uploadImage('__one');
                    if ($stored) {
                        Database::insert('portfolio_images', ['portfolio_id' => $pid, 'image' => $stored]);
                        $added++;
                    }
                } catch (RuntimeException $e) {
                    flash(cleanText($files['name'][$i], 80) . ': ' . $e->getMessage(), 'error');
                }
            }
            unset($_FILES['__one']);
        }

        flash($added . ' photo(s) added.');
        redirect('admin/portfolios/images/' . $pid);
    }

    adminView('portfolio-images', [
        'title'  => 'Photos — ' . $item['title'],
        'active' => 'portfolios',
        'item'   => $item,
        'images' => Database::all(
            'SELECT * FROM portfolio_images WHERE portfolio_id = ? ORDER BY sort_order, id',
            [$pid]
        ),
    ]);
    exit;
}

/* ============================================================ generic CRUD */

if (!isset($MODULES[$action])) {
    http_response_code(404);
    adminView('404', ['title' => 'Not found', 'active' => '']);
    exit;
}

$mod   = $MODULES[$action];
$table = $mod['table'];

if (!empty($mod['super_only'])) {
    Auth::requireSuper();
}

$sub = $seg[2] ?? '';

/* ---------------------------------------------------------------- toggle */
if ($sub === 'toggle' && $isPost) {
    csrfCheck();
    $id    = (int) ($seg[3] ?? 0);
    $field = (string) ($_POST['field'] ?? 'status');
    if (!in_array($field, ['status', 'featured'], true)) {
        $field = 'status';
    }
    Database::run("UPDATE `$table` SET `$field` = 1 - `$field` WHERE id = ?", [$id]);
    flash('Updated.');
    redirect('admin/' . $action);
}

/* ---------------------------------------------------------------- delete */
if ($sub === 'delete' && $isPost) {
    csrfCheck();
    $id  = (int) ($seg[3] ?? 0);
    $old = Database::one("SELECT * FROM `$table` WHERE id = ?", [$id]);

    if ($table === 'admins' && $id === (int) Auth::user()['id']) {
        flash('You cannot delete the account you are signed in with.', 'error');
        redirect('admin/admins');
    }

    if ($old) {
        foreach ($mod['fields'] as $f) {
            if ($f['type'] === 'image') {
                deleteUpload($old[$f['name']] ?? null);
            }
        }
        if ($table === 'portfolios') {
            foreach (Database::all('SELECT image FROM portfolio_images WHERE portfolio_id = ?', [$id]) as $pi) {
                deleteUpload($pi['image']);
            }
        }
        Database::delete($table, $id);
        flash($mod['singular'] . ' deleted.');
    }
    redirect('admin/' . $action);
}

/* ------------------------------------------------------------ create / edit */
if ($sub === 'create' || $sub === 'edit') {
    $id       = $sub === 'edit' ? (int) ($seg[3] ?? 0) : 0;
    $existing = [];

    if ($sub === 'edit') {
        $existing = Database::one("SELECT * FROM `$table` WHERE id = ?", [$id]) ?? [];
        if (!$existing) {
            flash('That record no longer exists.', 'error');
            redirect('admin/' . $action);
        }
    }

    $errors = [];

    if ($isPost) {
        csrfCheck();
        [$row, $errors] = readFields($mod, $existing);

        if (!$errors) {
            if (!empty($mod['slug'])) {
                $source      = (string) ($row[$mod['slug']] ?? $existing[$mod['slug']] ?? '');
                $row['slug'] = uniqueSlug($table, slugify($source), $id ?: null);
            }

            if ($sub === 'edit') {
                Database::update($table, $row, $id);
                flash($mod['singular'] . ' updated.');
            } else {
                $newId = Database::insert($table, $row);
                flash($mod['singular'] . ' added.');
                if (($mod['extra'] ?? '') === 'images') {
                    redirect('admin/' . $action . '/images/' . $newId);
                }
            }
            redirect('admin/' . $action);
        }

        // Keep what the user typed on screen when validation failed
        $existing = array_merge($existing, array_filter($row, static fn ($v) => $v !== null));
    }

    adminView('form', [
        'title'  => ($sub === 'edit' ? 'Edit ' : 'Add ') . strtolower($mod['singular']),
        'active' => $action,
        'mod'    => $mod,
        'modKey' => $action,
        'row'    => $existing,
        'isEdit' => $sub === 'edit',
        'errors' => $errors,
    ]);
    exit;
}

/* ------------------------------------------------------------------ listing */
$page  = max(1, (int) ($_GET['page'] ?? 1));
$total = (int) Database::value("SELECT COUNT(*) FROM `$table`");
$rows  = Database::all(
    "SELECT * FROM `$table` ORDER BY " . $mod['order'] . ' LIMIT ' . ADMIN_PER_PAGE
    . ' OFFSET ' . (($page - 1) * ADMIN_PER_PAGE)
);

adminView('list', [
    'title'  => $mod['label'],
    'active' => $action,
    'mod'    => $mod,
    'modKey' => $action,
    'rows'   => $rows,
    'page'   => $page,
    'pages'  => (int) ceil($total / ADMIN_PER_PAGE),
    'total'  => $total,
]);
