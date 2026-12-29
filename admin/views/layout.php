<?php
/** @var array $adm @var string $content */
$me       = Auth::user();
$MODULES  = $MODULES ?? adminModules();
$newCount = (int) Database::value("SELECT COUNT(*) FROM enquiries WHERE status = 'new'");

$navGroups = [
    'Leads'   => [['enquiries', 'Enquiries', $newCount]],
    'Content' => [
        ['sliders', 'Home Slider', 0],
        ['services', 'Services', 0],
        ['portfolios', 'Portfolio', 0],
        ['gallery_categories', 'Gallery Albums', 0],
        ['galleries', 'Gallery Photos', 0],
        ['testimonials', 'Testimonials', 0],
        ['team', 'Team', 0],
        ['posts', 'Blog Posts', 0],
        ['faqs', 'FAQs', 0],
    ],
    'System'  => [
        ['settings', 'Site Settings', 0],
        ['admins', 'Admin Users', 0],
        ['profile', 'My Profile', 0],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($adm['title']) ?> — Admin</title>
<link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=1">
</head>
<body>
<div class="shell">

  <aside class="side" id="side">
    <a class="side-brand" href="<?= url('admin') ?>" style="text-decoration:none">
      <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="19" cy="29" r="10"/><circle cx="29" cy="29" r="10"/>
        <path d="M24 7l3.4 7h-6.8z" fill="currentColor" stroke="none"/>
      </svg>
      <span>
        <strong><?= e(setting('site_name')) ?></strong>
        <small>Control panel</small>
      </span>
    </a>

    <nav class="side-nav">
      <a class="<?= $adm['active'] === 'dashboard' ? 'is-active' : '' ?>" href="<?= url('admin') ?>">
        <span class="dot"></span>Dashboard
      </a>

      <?php foreach ($navGroups as $groupName => $links): ?>
        <h4><?= e($groupName) ?></h4>
        <?php foreach ($links as [$key, $label, $count]):
          if ($key === 'admins' && !Auth::isSuper()) continue;
          if ($key === 'settings' && !Auth::isSuper()) continue; ?>
          <a class="<?= $adm['active'] === $key ? 'is-active' : '' ?>" href="<?= url('admin/' . $key) ?>">
            <span class="dot"></span><?= e($label) ?>
            <?php if ($count > 0): ?><span class="badge badge-new"><?= $count ?></span><?php endif; ?>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>

    <div class="side-foot">
      <a href="<?= url('') ?>" target="_blank" rel="noopener">↗ View website</a>
      <a href="<?= url('admin/logout') ?>">→ Sign out</a>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <button class="sidetoggle" id="sideToggle" type="button" aria-label="Menu">☰</button>
      <h1><?= e($adm['title']) ?></h1>
      <div class="topbar-right">
        <a class="btn btn-light btn-sm" href="<?= url('') ?>" target="_blank" rel="noopener">View site</a>
        <span class="who">
          <span class="who-av"><?= e(mb_strtoupper(mb_substr((string) $me['name'], 0, 1))) ?></span>
          <span><?= e($me['name']) ?><br><small class="muted"><?= e($me['role'] === 'super' ? 'Super admin' : 'Editor') ?></small></span>
        </span>
      </div>
    </header>

    <div class="content">
      <?php foreach (takeFlash() as $f): ?>
        <div class="alert alert-<?= $f['type'] === 'error' ? 'error' : 'success' ?>"><?= e($f['msg']) ?></div>
      <?php endforeach; ?>

      <?= $content ?>
    </div>
  </div>
</div>

<script>
(function(){
  var t = document.getElementById('sideToggle'), s = document.getElementById('side');
  if (t && s) { t.addEventListener('click', function(){ s.classList.toggle('is-open'); }); }

  document.querySelectorAll('form[data-confirm]').forEach(function(f){
    f.addEventListener('submit', function(e){
      if (!window.confirm(f.getAttribute('data-confirm'))) { e.preventDefault(); }
    });
  });
})();
</script>
</body>
</html>
