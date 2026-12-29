<?php /** @var array $page @var string $content */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page['title']) ?></title>
<meta name="description" content="<?= e($page['meta_desc']) ?>">
<link rel="canonical" href="<?= e(BASE_URL . ($page['route'] === 'home' ? '/' : $_SERVER['REQUEST_URI'] ?? '')) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($page['title']) ?>">
<meta property="og:description" content="<?= e($page['meta_desc']) ?>">
<link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>?v=5">
<script type="application/ld+json">
<?= json_encode([
    '@context'  => 'https://schema.org',
    '@type'     => 'LocalBusiness',
    'name'      => setting('site_name'),
    'image'     => BASE_URL . asset('img/favicon.svg'),
    'telephone' => setting('phone'),
    'email'     => setting('email'),
    'url'       => BASE_URL,
    'address'   => ['@type' => 'PostalAddress', 'streetAddress' => setting('address')],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => setting('stat_rating', '4.9'),
        'reviewCount' => (int) Database::value('SELECT COUNT(*) FROM testimonials WHERE status = 1'),
    ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
</head>
<body class="route-<?= e($page['route'] ?: 'page') ?>">

<a class="skip-link" href="#main">Skip to content</a>

<?php require VIEW_DIR . '/layout/header.php'; ?>

<main id="main">
<?php if ($page['route'] !== 'home' && $page['hero_title'] !== ''): ?>
  <section class="pagehead"<?= $page['hero_image'] ? ' style="--ph-img:url(' . e(img($page['hero_image'])) . ')"' : '' ?>>
    <div class="wrap">
      <nav class="crumbs" aria-label="Breadcrumb">
        <a href="<?= url('') ?>">Home</a>
        <?php if ($page['hero_crumb']): ?>
          <span>/</span><a href="<?= url(strtolower($page['hero_crumb'])) ?>"><?= e($page['hero_crumb']) ?></a>
        <?php endif; ?>
        <span>/</span><strong><?= e($page['hero_title']) ?></strong>
      </nav>
      <h1 class="pagehead-title"><?= e($page['hero_title']) ?></h1>
    </div>
  </section>
<?php endif; ?>

<?php foreach (takeFlash() as $f): ?>
  <div class="wrap"><div class="alert alert--<?= e($f['type']) ?>"><?= e($f['msg']) ?></div></div>
<?php endforeach; ?>

<?= $content ?>
</main>

<?php require VIEW_DIR . '/layout/footer.php'; ?>

<div class="floatbar">
  <a class="floatbar-btn floatbar-btn--wa" href="<?= e(whatsappLink('Hi! I would like to discuss my event.')) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 00-8.6 15.1L2 22l4.9-1.4A10 10 0 1012 2zm0 2a8 8 0 11-4.2 14.8l-.4-.2-2.6.7.7-2.6-.2-.4A8 8 0 0112 4zm-3 4c-.3 0-.7.1-1 .5-.3.4-.9 1.2-.6 2.3.3 1.1 1 2 2.3 3.3 1.6 1.5 3 2 4 2.1.9.1 1.6-.4 1.9-.9.2-.4.3-.9.2-1.1 0-.1-.2-.2-.5-.3l-1.4-.6c-.2-.1-.4 0-.6.2l-.5.6c-.1.2-.3.2-.5.1-.5-.2-1.2-.6-1.8-1.3-.5-.5-.8-1-1-1.4-.1-.2 0-.4.1-.5l.4-.5c.1-.2.2-.4.1-.6l-.5-1.3c-.1-.3-.2-.4-.4-.4H9z"/></svg>
  </a>
  <a class="floatbar-btn floatbar-btn--call" href="<?= e(phoneLink()) ?>" aria-label="Call us">
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 2A2 2 0 004.7 3.4l-.6 1.9a3 3 0 00.6 2.9 24 24 0 009.1 9.1 3 3 0 002.9.6l1.9-.6A2 2 0 0020 15.4V13a1 1 0 00-.8-1l-3.4-.7a1 1 0 00-1 .4l-.8 1.1a17 17 0 01-4.8-4.8l1.1-.8a1 1 0 00.4-1L10 3a1 1 0 00-1-.8H6.6z"/></svg>
  </a>
</div>

<script src="<?= asset('js/main.js') ?>?v=1" defer></script>
</body>
</html>
