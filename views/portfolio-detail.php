<?php /** @var array $item @var array $images @var array $more */ ?>

<section class="section">
  <div class="wrap">
    <div class="detail-meta reveal">
      <?php if ($item['couple_names']): ?><div><small>Clients</small><strong><?= e($item['couple_names']) ?></strong></div><?php endif; ?>
      <?php if ($item['event_type']): ?><div><small>Event</small><strong><?= e($item['event_type']) ?></strong></div><?php endif; ?>
      <?php if ($item['venue']): ?><div><small>Venue</small><strong><?= e($item['venue']) ?></strong></div><?php endif; ?>
      <?php if ($item['city']): ?><div><small>City</small><strong><?= e($item['city']) ?></strong></div><?php endif; ?>
      <?php if ($item['event_date']): ?><div><small>Date</small><strong><?= e(fdate($item['event_date'])) ?></strong></div><?php endif; ?>
      <?php if ($item['guest_count']): ?><div><small>Guests</small><strong><?= e($item['guest_count']) ?></strong></div><?php endif; ?>
    </div>

    <div class="plain reveal" style="margin-bottom:48px">
      <?= $item['description'] ?: '' ?>
    </div>

    <?php if ($images): ?>
      <div class="gal-grid">
        <?php foreach ($images as $im): ?>
          <a class="gal-item reveal" href="<?= img($im['image'], (int) $im['id']) ?>" data-lightbox="<?= img($im['image'], (int) $im['id']) ?>" data-caption="<?= e($item['title']) ?>">
            <img src="<?= img($im['image'], (int) $im['id']) ?>" alt="<?= e($item['title']) ?>" loading="lazy">
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="center" style="margin-top:52px">
      <a class="btn btn--gold" href="<?= url('contact') ?>">Plan Something Like This</a>
    </div>
  </div>
</section>

<?php if ($more): ?>
<section class="section section--sand">
  <div class="wrap">
    <div class="section-head center"><p class="eyebrow">More Work</p><h2>Other Celebrations</h2></div>
    <div class="port-grid">
      <?php foreach ($more as $p): ?>
        <a class="port-card reveal" href="<?= url('portfolio/' . $p['slug']) ?>">
          <img src="<?= img($p['cover_image'], $p['slug'], 'dark') ?>" alt="<?= e($p['title']) ?>" loading="lazy">
          <div class="port-meta">
            <small><?= e($p['event_type'] ?: 'Wedding') ?></small>
            <h3><?= e($p['couple_names'] ?: $p['title']) ?></h3>
            <p><?= e($p['venue']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
