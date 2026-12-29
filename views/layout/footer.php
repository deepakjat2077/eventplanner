<?php
$fServices = Database::all('SELECT title, slug FROM services WHERE status = 1 ORDER BY sort_order LIMIT 6');
$fPosts    = Database::all('SELECT title, slug, published_at FROM posts WHERE status = 1 ORDER BY published_at DESC LIMIT 3');
?>
<section class="cta-strip">
  <div class="wrap cta-strip-in">
    <div>
      <p class="eyebrow">Let's begin</p>
      <h2>Ready to plan something unforgettable?</h2>
      <p class="cta-strip-sub">Tell us your date and guest count. We will come back with venue options and a realistic budget within 48 hours.</p>
    </div>
    <div class="cta-strip-btns">
      <a class="btn btn--gold" href="<?= url('contact') ?>">Request a Proposal</a>
      <a class="btn btn--ghost-light" href="<?= e(whatsappLink('Hi! I would like to discuss my event.')) ?>" target="_blank" rel="noopener">WhatsApp Us</a>
    </div>
  </div>
</section>

<footer class="site-foot">
  <div class="wrap foot-grid">

    <div class="foot-col foot-col--brand">
      <a class="brand brand--foot" href="<?= url('') ?>">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.6">
            <circle cx="19" cy="29" r="11"/><circle cx="29" cy="29" r="11"/>
            <path d="M24 6l3 7h-6z" fill="currentColor" stroke="none"/>
          </svg>
        </span>
        <span class="brand-text"><strong><?= e(setting('site_name')) ?></strong><em><?= e(setting('site_tagline')) ?></em></span>
      </a>
      <p class="foot-about"><?= e(setting('footer_about')) ?></p>
      <ul class="foot-contact">
        <li><span>&#9906;</span><?= e(setting('address')) ?></li>
        <li><span>&#9742;</span><a href="<?= e(phoneLink()) ?>"><?= e(setting('phone')) ?></a></li>
        <li><span>&#9993;</span><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li>
      </ul>
      <div class="foot-social">
        <?php foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube'] as $k => $lbl):
          if (setting($k) === '') continue; ?>
          <a href="<?= e(setting($k)) ?>" target="_blank" rel="noopener"><?= e($lbl) ?></a>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="foot-col">
      <h3>Services</h3>
      <ul class="foot-links">
        <?php foreach ($fServices as $s): ?>
          <li><a href="<?= url('services/' . $s['slug']) ?>"><?= e($s['title']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div class="foot-col">
      <h3>Company</h3>
      <ul class="foot-links">
        <li><a href="<?= url('about') ?>">About Us</a></li>
        <li><a href="<?= url('portfolio') ?>">Our Work</a></li>
        <li><a href="<?= url('gallery') ?>">Gallery</a></li>
        <li><a href="<?= url('testimonials') ?>">Reviews</a></li>
        <li><a href="<?= url('faq') ?>">FAQ</a></li>
        <li><a href="<?= url('contact') ?>">Contact Us</a></li>
      </ul>
    </div>

    <div class="foot-col">
      <h3>From the Journal</h3>
      <ul class="foot-posts">
        <?php foreach ($fPosts as $p): ?>
          <li>
            <a href="<?= url('blog/' . $p['slug']) ?>"><?= e($p['title']) ?></a>
            <time><?= e(fdate($p['published_at'])) ?></time>
          </li>
        <?php endforeach; ?>
      </ul>

      <form class="subscribe" id="subscribe" method="post" action="<?= url('subscribe') ?>">
        <?= csrfField() ?>
        <input type="hidden" name="back" value="<?= e($page['route'] === 'home' ? '' : $page['route']) ?>">
        <label for="subEmail">Newsletter</label>
        <div class="subscribe-row">
          <input id="subEmail" type="email" name="email" placeholder="your@email.com" required>
          <button class="btn btn--gold" type="submit">Join</button>
        </div>
      </form>
    </div>

  </div>

  <div class="foot-bottom">
    <div class="wrap foot-bottom-in">
      <p>&copy; <?= date('Y') ?> <?= e(setting('site_name')) ?>. All rights reserved.</p>
      <nav>
        <a href="<?= url('privacy-policy') ?>">Privacy Policy</a>
        <a href="<?= url('terms') ?>">Terms &amp; Conditions</a>
        <a href="<?= url('admin') ?>">Admin</a>
      </nav>
    </div>
  </div>
</footer>
