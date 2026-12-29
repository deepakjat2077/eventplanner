<?php /** @var array $service @var array $others */ ?>

<section class="section">
  <div class="wrap article">
    <article class="article-body reveal">
      <?php if ($service['image']): ?>
        <img class="article-cover" src="<?= img($service['image']) ?>" alt="<?= e($service['title']) ?>">
      <?php endif; ?>

      <p class="eyebrow">Service</p>
      <h2><?= e($service['title']) ?></h2>
      <?php if ($service['short_desc']): ?><p class="lead"><?= e($service['short_desc']) ?></p><?php endif; ?>

      <?= $service['description'] ?: '' ?>

      <?php if ($service['price_from']): ?>
        <div class="detail-meta" style="margin-top:36px">
          <div><small>Starting from</small><strong><?= e($service['price_from']) ?></strong></div>
          <div><small>Typical lead time</small><strong>3 – 9 months</strong></div>
          <div><small>Covers</small><strong>Planning, vendors &amp; on-ground team</strong></div>
        </div>
        <p class="form-note">Final pricing depends on guest count, city, venue and the number of functions. We quote only after a conversation.</p>
      <?php endif; ?>

      <div class="hero-btns">
        <a class="btn btn--gold" href="<?= url('contact') ?>">Enquire About This Service</a>
        <a class="btn btn--ghost" href="<?= e(whatsappLink('Hi! I want to know more about ' . $service['title'] . '.')) ?>" target="_blank" rel="noopener">WhatsApp Us</a>
      </div>
    </article>

    <aside class="sidebar">
      <?php if ($others): ?>
      <div class="side-box">
        <h3>Other Services</h3>
        <ul class="side-list">
          <?php foreach ($others as $o): ?>
            <li><a href="<?= url('services/' . $o['slug']) ?>"><?= e($o['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <div class="side-box side-cta">
        <h3>Talk to a Planner</h3>
        <p>Have a date in mind? Call us and get honest answers in ten minutes.</p>
        <p style="font:500 1.15rem var(--ff-body);color:#fff;margin:0 0 18px"><a href="<?= e(phoneLink()) ?>" style="color:#fff"><?= e(setting('phone')) ?></a></p>
        <a class="btn btn--gold btn--sm" href="<?= url('contact') ?>">Request a Proposal</a>
      </div>
    </aside>
  </div>
</section>
