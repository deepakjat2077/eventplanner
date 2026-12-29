<?php /** @var array $cats, $photos @var string $active */ ?>

<section class="section">
  <div class="wrap">
    <?php if ($cats): ?>
      <nav class="gal-filter" aria-label="Gallery categories">
        <a class="<?= $active === '' ? 'is-active' : '' ?>" href="<?= url('gallery') ?>">All</a>
        <?php foreach ($cats as $c): ?>
          <a class="<?= $active === $c['slug'] ? 'is-active' : '' ?>" href="<?= url('gallery') ?>?c=<?= e(urlencode($c['slug'])) ?>"><?= e($c['name']) ?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>

    <?php if (!$photos): ?>
      <p class="center lead">Photographs are being added to this album. Please check back shortly.</p>
    <?php else: ?>
      <div class="gal-grid">
        <?php foreach ($photos as $g): ?>
          <a class="gal-item reveal" href="<?= img($g['image'], (int) $g['id']) ?>" data-lightbox="<?= img($g['image'], (int) $g['id']) ?>" data-caption="<?= e($g['title']) ?>">
            <img src="<?= img($g['image'], (int) $g['id']) ?>" alt="<?= e($g['title'] ?: 'Gallery image') ?>" loading="lazy">
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
