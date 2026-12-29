<?php /** @var array $items */ ?>

<section class="section">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Portfolio</p>
      <h2>Weddings &amp; Events We Have Produced</h2>
      <p class="lead">Real venues, real guest counts, real briefs. Open any one to see how it came together.</p>
    </div>

    <?php if (!$items): ?>
      <p class="center lead">Our portfolio is being updated. Please check back shortly.</p>
    <?php else: ?>
      <div class="port-grid">
        <?php foreach ($items as $p): ?>
          <a class="port-card reveal" href="<?= url('portfolio/' . $p['slug']) ?>">
            <img src="<?= img($p['cover_image'], $p['slug'], 'dark') ?>" alt="<?= e($p['title']) ?>" loading="lazy">
            <div class="port-meta">
              <small><?= e($p['event_type'] ?: 'Wedding') ?><?= $p['event_date'] ? ' · ' . e(fdate($p['event_date'], 'M Y')) : '' ?></small>
              <h3><?= e($p['couple_names'] ?: $p['title']) ?></h3>
              <p><?= e(trim(($p['venue'] ?: '') . ($p['city'] ? ', ' . $p['city'] : ''), ', ')) ?></p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
