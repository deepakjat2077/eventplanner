<?php /** @var array $services */ ?>

<section class="section">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">What We Do</p>
      <h2>Services Built Around Your Celebration</h2>
      <p class="lead">Take the full mandate or pick only what you need. Every service runs on the same written process, the same vendor standards and the same on-ground team discipline.</p>
    </div>

    <div class="svc-grid">
      <?php foreach ($services as $s): ?>
        <article class="svc-card reveal">
          <?= serviceIcon($s['icon']) ?>
          <h3><a href="<?= url('services/' . $s['slug']) ?>"><?= e($s['title']) ?></a></h3>
          <?php if ($s['price_from']): ?><span class="svc-price">From <?= e($s['price_from']) ?></span><?php endif; ?>
          <p><?= e($s['short_desc']) ?></p>
          <a class="link-more" href="<?= url('services/' . $s['slug']) ?>">Learn more</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="wrap contact-grid">
    <div class="reveal">
      <p class="eyebrow">Not sure what you need?</p>
      <h2>Start With a Free Consultation</h2>
      <p class="lead">Tell us the date, the city and roughly how many guests. We will tell you honestly which services you actually need — and which you can skip.</p>
      <div class="contact-cards" style="margin-top:28px">
        <div class="contact-card">
          <span class="ico">&#9742;</span>
          <div><h3>Call us</h3><p><a href="<?= e(phoneLink()) ?>"><?= e(setting('phone')) ?></a></p></div>
        </div>
        <div class="contact-card">
          <span class="ico">&#9993;</span>
          <div><h3>Email us</h3><p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p></div>
        </div>
      </div>
    </div>
    <div class="reveal">
      <?php $formTitle = 'Request a Proposal'; $backRoute = 'services'; require VIEW_DIR . '/partials/enquiry-form.php'; ?>
    </div>
  </div>
</section>
