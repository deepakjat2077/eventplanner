<?php
$nav = [
    ''             => 'Home',
    'about'        => 'About Us',
    'services'     => 'Services',
    'portfolio'    => 'Our Work',
    'gallery'      => 'Gallery',
    'blog'         => 'Blog',
    'contact'      => 'Contact',
];
$routeKey = $page['route'] === 'home' ? '' : $page['route'];
?>
<div class="topbar">
  <div class="wrap topbar-in">
    <a class="topbar-item" href="mailto:<?= e(setting('email')) ?>">
      <span class="ico">&#9993;</span><?= e(setting('email')) ?>
    </a>
    <span class="topbar-item topbar-item--addr"><span class="ico">&#9906;</span><?= e(setting('address')) ?></span>
    <span class="topbar-social">
      <?php foreach (['facebook' => 'f', 'instagram' => 'ig', 'linkedin' => 'in'] as $k => $lbl):
        if (setting($k) === '') continue; ?>
        <a href="<?= e(setting($k)) ?>" target="_blank" rel="noopener" aria-label="<?= e($k) ?>"><?= e($lbl) ?></a>
      <?php endforeach; ?>
    </span>
  </div>
</div>

<header class="site-head" id="siteHead">
  <div class="wrap site-head-in">
    <a class="brand" href="<?= url('') ?>">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6">
          <circle cx="19" cy="29" r="11"/><circle cx="29" cy="29" r="11"/>
          <path d="M24 6l3 7h-6z" fill="currentColor" stroke="none"/>
        </svg>
      </span>
      <span class="brand-text">
        <strong><?= e(setting('site_name')) ?></strong>
        <em><?= e(setting('site_tagline')) ?></em>
      </span>
    </a>

    <nav class="nav" id="nav" aria-label="Main">
      <ul>
        <?php foreach ($nav as $path => $label): ?>
          <li><a<?= $routeKey === $path ? ' class="is-active"' : '' ?> href="<?= url($path) ?>"><?= e($label) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="head-actions">
      <a class="head-phone" href="<?= e(phoneLink()) ?>">
        <small>Talk to a planner</small>
        <strong><?= e(setting('phone')) ?></strong>
      </a>
      <a class="btn btn--gold head-cta" href="<?= url('contact') ?>">Get a Quote</a>
      <button class="burger" id="burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="nav">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>
