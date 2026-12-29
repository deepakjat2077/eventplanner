<?php
/**
 * Front controller. Every request enters here, so no URL ever needs a
 * .php extension.
 */

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

// -------------------------------------------------------- resolve the route
$uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$uri  = rawurldecode($uri);

if (BASE_PATH !== '' && str_starts_with($uri, BASE_PATH)) {
    $uri = substr($uri, strlen(BASE_PATH));
}

$route = trim($uri, '/');
$route = preg_replace('#/+#', '/', $route) ?? '';
$seg   = $route === '' ? [] : explode('/', $route);

// ------------------------------------------------------------- admin area
if (($seg[0] ?? '') === 'admin') {
    require __DIR__ . '/admin/router.php';
    exit;
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// ------------------------------------------------------------ form handlers
if ($method === 'POST') {
    require __DIR__ . '/app/forms.php';
    handlePublicPost($route);
    exit;
}

// ---------------------------------------------------------- public routing
switch ($seg[0] ?? '') {

    case '':
        $sliders = Database::all('SELECT * FROM sliders WHERE status = 1 ORDER BY sort_order, id');
        view('home', [
            'route'        => 'home',
            'title'        => setting('meta_title', setting('site_name')),
            'sliders'      => $sliders,
            'services'     => Database::all('SELECT * FROM services WHERE status = 1 AND featured = 1 ORDER BY sort_order, id LIMIT 6'),
            'portfolios'   => Database::all('SELECT * FROM portfolios WHERE status = 1 ORDER BY featured DESC, event_date DESC LIMIT 6'),
            'testimonials' => Database::all('SELECT * FROM testimonials WHERE status = 1 ORDER BY sort_order, id LIMIT 6'),
            'posts'        => Database::all('SELECT * FROM posts WHERE status = 1 ORDER BY published_at DESC LIMIT 3'),
            'gallery'      => Database::all('SELECT * FROM galleries WHERE status = 1 ORDER BY sort_order, id DESC LIMIT 8'),
            'faqs'         => Database::all('SELECT * FROM faqs WHERE status = 1 ORDER BY sort_order, id LIMIT 6'),
        ]);
        break;

    case 'about':
        view('about', [
            'route'      => 'about',
            'title'      => 'About Us — ' . setting('site_name'),
            'meta_desc'  => excerpt(setting('about_short'), 28),
            'hero_title' => 'About Us',
            'team'       => Database::all('SELECT * FROM team WHERE status = 1 ORDER BY sort_order, id'),
            'faqs'       => Database::all('SELECT * FROM faqs WHERE status = 1 ORDER BY sort_order, id'),
        ]);
        break;

    case 'services':
        if (isset($seg[1])) {
            $service = Database::one('SELECT * FROM services WHERE slug = ? AND status = 1', [$seg[1]]);
            if (!$service) {
                notFound();
            }
            view('service-detail', [
                'route'      => 'services',
                'title'      => $service['title'] . ' — ' . setting('site_name'),
                'meta_desc'  => $service['short_desc'] ?: excerpt($service['description']),
                'hero_title' => $service['title'],
                'hero_crumb' => 'Services',
                'hero_image' => $service['image'],
                'service'    => $service,
                'others'     => Database::all('SELECT title, slug, icon FROM services WHERE status = 1 AND id <> ? ORDER BY sort_order LIMIT 8', [(int) $service['id']]),
            ]);
            break;
        }
        view('services', [
            'route'      => 'services',
            'title'      => 'Our Services — ' . setting('site_name'),
            'meta_desc'  => 'Full wedding planning, destination weddings, decor, guest management, catering and entertainment.',
            'hero_title' => 'Our Services',
            'services'   => Database::all('SELECT * FROM services WHERE status = 1 ORDER BY sort_order, id'),
        ]);
        break;

    case 'portfolio':
        if (isset($seg[1])) {
            $item = Database::one('SELECT * FROM portfolios WHERE slug = ? AND status = 1', [$seg[1]]);
            if (!$item) {
                notFound();
            }
            view('portfolio-detail', [
                'route'      => 'portfolio',
                'title'      => $item['title'] . ' — ' . setting('site_name'),
                'meta_desc'  => excerpt($item['description']),
                'hero_title' => $item['title'],
                'hero_crumb' => 'Portfolio',
                'hero_image' => $item['cover_image'],
                'item'       => $item,
                'images'     => Database::all('SELECT * FROM portfolio_images WHERE portfolio_id = ? ORDER BY sort_order, id', [(int) $item['id']]),
                'more'       => Database::all('SELECT * FROM portfolios WHERE status = 1 AND id <> ? ORDER BY event_date DESC LIMIT 3', [(int) $item['id']]),
            ]);
            break;
        }
        view('portfolio', [
            'route'      => 'portfolio',
            'title'      => 'Our Work — ' . setting('site_name'),
            'meta_desc'  => 'Real weddings and events we have planned and produced.',
            'hero_title' => 'Our Work',
            'items'      => Database::all('SELECT * FROM portfolios WHERE status = 1 ORDER BY featured DESC, event_date DESC'),
        ]);
        break;

    case 'gallery':
        $catSlug = $_GET['c'] ?? '';
        $cats    = Database::all('SELECT * FROM gallery_categories WHERE status = 1 ORDER BY sort_order, id');
        if ($catSlug !== '') {
            $photos = Database::all(
                'SELECT g.* FROM galleries g JOIN gallery_categories c ON c.id = g.category_id
                 WHERE g.status = 1 AND c.slug = ? ORDER BY g.sort_order, g.id DESC',
                [$catSlug]
            );
        } else {
            $photos = Database::all('SELECT * FROM galleries WHERE status = 1 ORDER BY sort_order, id DESC');
        }
        view('gallery', [
            'route'      => 'gallery',
            'title'      => 'Gallery — ' . setting('site_name'),
            'hero_title' => 'Gallery',
            'cats'       => $cats,
            'photos'     => $photos,
            'active'     => $catSlug,
        ]);
        break;

    case 'blog':
        if (isset($seg[1])) {
            $post = Database::one('SELECT * FROM posts WHERE slug = ? AND status = 1', [$seg[1]]);
            if (!$post) {
                notFound();
            }
            view('blog-detail', [
                'route'      => 'blog',
                'title'      => ($post['meta_title'] ?: $post['title']) . ' — ' . setting('site_name'),
                'meta_desc'  => $post['meta_desc'] ?: $post['excerpt'],
                'hero_title' => $post['title'],
                'hero_crumb' => 'Blog',
                'hero_image' => $post['image'],
                'post'       => $post,
                'recent'     => Database::all('SELECT title, slug, image, published_at FROM posts WHERE status = 1 AND id <> ? ORDER BY published_at DESC LIMIT 4', [(int) $post['id']]),
            ]);
            break;
        }
        $perPage = 6;
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $total   = (int) Database::value('SELECT COUNT(*) FROM posts WHERE status = 1');
        view('blog', [
            'route'      => 'blog',
            'title'      => 'Blog — Insights & Inspiration — ' . setting('site_name'),
            'hero_title' => 'Insights & Inspiration',
            'posts'      => Database::all(
                'SELECT * FROM posts WHERE status = 1 ORDER BY published_at DESC LIMIT ' . $perPage . ' OFFSET ' . (($page - 1) * $perPage)
            ),
            'pager'      => paginate($total, $perPage, $page, 'blog'),
        ]);
        break;

    case 'testimonials':
        view('testimonials', [
            'route'        => 'testimonials',
            'title'        => 'Client Reviews — ' . setting('site_name'),
            'hero_title'   => 'What Our Clients Say',
            'testimonials' => Database::all('SELECT * FROM testimonials WHERE status = 1 ORDER BY sort_order, id'),
        ]);
        break;

    case 'faq':
        view('faq', [
            'route'      => 'faq',
            'title'      => 'Frequently Asked Questions — ' . setting('site_name'),
            'hero_title' => 'Frequently Asked Questions',
            'faqs'       => Database::all('SELECT * FROM faqs WHERE status = 1 ORDER BY sort_order, id'),
        ]);
        break;

    case 'contact':
        view('contact', [
            'route'      => 'contact',
            'title'      => 'Contact Us — ' . setting('site_name'),
            'meta_desc'  => 'Talk to our planners about your wedding or event. ' . setting('phone'),
            'hero_title' => 'Contact Us',
            'services'   => Database::all('SELECT title FROM services WHERE status = 1 ORDER BY sort_order'),
        ]);
        break;

    case 'thank-you':
        view('thank-you', [
            'route'      => 'contact',
            'title'      => 'Thank You — ' . setting('site_name'),
            'hero_title' => 'Thank You',
        ]);
        break;

    case 'privacy-policy':
        view('legal', [
            'route'      => 'privacy',
            'title'      => 'Privacy Policy — ' . setting('site_name'),
            'hero_title' => 'Privacy Policy',
            'doc'        => 'privacy',
        ]);
        break;

    case 'terms':
    case 'terms-and-conditions':
        view('legal', [
            'route'      => 'terms',
            'title'      => 'Terms & Conditions — ' . setting('site_name'),
            'hero_title' => 'Terms & Conditions',
            'doc'        => 'terms',
        ]);
        break;

    case 'sitemap.xml':
        require __DIR__ . '/app/sitemap.php';
        break;

    default:
        notFound();
}
