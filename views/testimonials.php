<?php /** @var array $testimonials */ ?>

<section class="section">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Reviews</p>
      <h2>In Our Clients' Own Words</h2>
      <p class="lead">Average rating <?= e(setting('stat_rating', '4.9')) ?> out of 5 across <?= count($testimonials) ?> published reviews.</p>
    </div>

    <?php if (!$testimonials): ?>
      <p class="center lead">Reviews are being added shortly.</p>
    <?php else: ?>
      <div class="tst-grid">
        <?php foreach ($testimonials as $t): ?>
          <article class="tst-card reveal">
            <div class="tst-stars" aria-label="<?= (int) $t['rating'] ?> out of 5"><?= stars((int) $t['rating']) ?></div>
            <blockquote><?= e($t['message']) ?></blockquote>
            <div class="tst-who">
              <?php if ($t['photo']): ?>
                <img src="<?= img($t['photo']) ?>" alt="<?= e($t['name']) ?>" loading="lazy">
              <?php else: ?>
                <span class="tst-avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($t['name'], 0, 1))) ?></span>
              <?php endif; ?>
              <div>
                <strong><?= e($t['name']) ?></strong>
                <span><?= e(trim(($t['event_type'] ?: '') . ($t['city'] ? ' · ' . $t['city'] : ''), ' ·')) ?></span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
