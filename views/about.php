<?php /** @var array $team, $faqs */ ?>

<section class="section">
  <div class="wrap about-grid">
    <div class="about-media reveal">
      <img src="<?= placeholderImage('about-page') ?>" alt="<?= e(setting('site_name')) ?> team at work" loading="lazy">
      <span class="about-media-frame" aria-hidden="true"></span>
      <div class="about-badge">
        <strong><?= e(setting('stat_events', '650')) ?>+</strong>
        <span>Events<br>Delivered</span>
      </div>
    </div>
    <div class="reveal">
      <p class="eyebrow">Who We Are</p>
      <h2>A Planning Studio, Not a Vendor Agency</h2>
      <p class="lead"><?= e(setting('about_short')) ?></p>
      <p>We started in <?= e((string) (int) (date('Y') - (int) setting('stat_years', '12'))) ?> with one belief: a wedding should be the best few days of a family's life, not the most stressful. That means saying no to ideas that will not work, pricing honestly, and putting everything in writing before a single rupee is spent.</p>
      <p>Today a team of planners, designers and production staff runs weddings across Rajasthan and beyond — from 60-guest intimate ceremonies to 800-guest palace celebrations.</p>
      <a class="btn btn--gold" href="<?= url('contact') ?>">Book a Consultation</a>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">How We Work</p>
      <h2>Four Steps, Every Single Time</h2>
    </div>
    <div class="svc-grid">
      <?php
      $steps = [
          ['01', 'Discovery', 'A long first conversation about your families, your must-haves and the real budget. No pitch deck.'],
          ['02', 'Blueprint', 'Venue shortlist, date lock, function flow, budget split and a design concept you sign off on.'],
          ['03', 'Build',     'Vendor contracts, tastings, rehearsals, guest logistics and weekly updates until the week of.'],
          ['04', 'Delivery',  'Our team on ground at every function with written run sheets — and a debrief afterwards.'],
      ];
      foreach ($steps as [$n, $t, $d]): ?>
        <article class="svc-card reveal">
          <span class="svc-price" style="font-size:1.6rem;font-family:var(--ff-display);letter-spacing:0"><?= e($n) ?></span>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section stats" style="padding-top:clamp(48px,6vw,78px);padding-bottom:clamp(48px,6vw,78px)">
  <div class="wrap stats-grid">
    <?php foreach ([
        [setting('stat_events', '650') . '+', 'Events Delivered'],
        [setting('stat_years', '12') . '+',   'Years in Business'],
        [setting('stat_cities', '24'),        'Cities & Destinations'],
        [setting('stat_rating', '4.9') . '/5','Average Client Rating'],
    ] as [$n, $l]): ?>
      <div class="stat reveal"><strong><?= e($n) ?></strong><span><?= e($l) ?></span></div>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($team): ?>
<section class="section">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">The People</p>
      <h2>Who You Will Actually Be Working With</h2>
      <p class="lead">The person who pitches your wedding is the person who runs it. Both names go in the contract.</p>
    </div>
    <div class="team-grid">
      <?php foreach ($team as $m): ?>
        <article class="team-card reveal">
          <div class="team-photo"><img src="<?= img($m['photo'], $m['name']) ?>" alt="<?= e($m['name']) ?>" loading="lazy"></div>
          <h3><?= e($m['name']) ?></h3>
          <small><?= e($m['designation']) ?></small>
          <p><?= e($m['bio']) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php if ($faqs): ?>
<section class="section section--sand">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">FAQ</p>
      <h2>Everything Else You Might Ask</h2>
    </div>
    <div class="faq-list">
      <?php foreach ($faqs as $i => $f): ?>
        <div class="faq-item<?= $i === 0 ? ' is-open' : '' ?>">
          <button class="faq-q" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($f['question']) ?></button>
          <div class="faq-a"><?= e($f['answer']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
