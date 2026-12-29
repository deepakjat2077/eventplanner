<?php /** @var array $sliders, $services, $portfolios, $testimonials, $posts, $gallery, $faqs */ ?>

<!-- ==================================================== hero -->
<section class="hero" aria-label="Introduction">
  <?php if (!$sliders): $sliders = [[
      'eyebrow'  => setting('hero_eyebrow'),
      'title'    => 'Your Dream Wedding,<br>Elegantly Crafted',
      'subtitle' => setting('about_short'),
      'image'    => null,
      'video'    => null,
      'btn_text' => 'Plan My Wedding',
      'btn_link' => '/contact',
  ]]; endif; ?>
  <?php foreach ($sliders as $i => $s):
      // An uploaded photo wins; otherwise one of the built-in artworks is used,
      // so the hero never looks unfinished.
      $bg    = $s['image'] ? img($s['image']) : heroArt($i);
      $video = trim((string) ($s['video'] ?? ''));
  ?>
    <div class="hero-slide<?= $i === 0 ? ' is-on' : '' ?>" style="background-image:url(<?= e($bg) ?>)">
      <?php if ($video !== ''): ?>
        <video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="<?= e($bg) ?>">
          <source src="<?= e($video) ?>" type="video/mp4">
        </video>
      <?php endif; ?>
      <div class="wrap">
        <div class="hero-inner">
          <?php if ($s['eyebrow']): ?><p class="eyebrow"><?= e($s['eyebrow']) ?></p><?php endif; ?>
          <h1><?= strip_tags((string) $s['title'], '<br>') ?></h1>
          <?php if ($s['subtitle']): ?><p><?= e($s['subtitle']) ?></p><?php endif; ?>
          <div class="hero-btns">
            <a class="btn btn--gold" href="<?= e(url(ltrim((string) ($s['btn_link'] ?: 'contact'), '/'))) ?>"><?= e($s['btn_text'] ?: 'Get in Touch') ?></a>
            <a class="btn btn--ghost-light" href="<?= url('portfolio') ?>">View Our Work</a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <?php if (count($sliders) > 1): ?>
    <div class="hero-dots">
      <?php foreach ($sliders as $i => $s): ?>
        <button type="button" class="<?= $i === 0 ? 'is-on' : '' ?>" aria-label="Slide <?= $i + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- ==================================================== features -->
<section class="features">
  <div class="wrap">
    <div class="features-grid">
      <?php
      $feats = [
          ['rings',  'Personalised Planning', 'No templates. Every wedding is built around your family, culture and budget.'],
          ['guests', 'Seamless Execution',    'Written run sheets, rehearsals and an on-ground team at every function.'],
          ['flower', 'Heritage Meets Modern', 'Rajasthani craft and contemporary design, held in careful balance.'],
          ['camera', 'Memories That Last',    'A vetted panel of photographers and film-makers matched to your style.'],
      ];
      foreach ($feats as [$ic, $t, $d]): ?>
        <div class="feature reveal">
          <?= serviceIcon($ic) ?>
          <h3><?= e($t) ?></h3>
          <p><?= e($d) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ==================================================== about -->
<section class="section">
  <div class="wrap about-grid">
    <div class="about-media reveal">
      <img src="<?= placeholderImage('about-home') ?>" alt="Wedding designed by <?= e(setting('site_name')) ?>" width="800" height="600" loading="lazy">
      <span class="about-media-frame" aria-hidden="true"></span>
      <div class="about-badge">
        <strong><?= e(setting('stat_years', '12')) ?>+</strong>
        <span>Years of<br>Experience</span>
      </div>
    </div>
    <div class="reveal">
      <p class="eyebrow">About <?= e(setting('site_name')) ?></p>
      <h2>Crafting Unforgettable Wedding Experiences</h2>
      <p class="lead"><?= e(setting('about_short')) ?></p>
      <ul class="about-points">
        <li>One lead planner from the first meeting to the last farewell — named in your contract.</li>
        <li>Transparent budgeting with vendor quotes shared openly, no hidden commissions.</li>
        <li>In-house design studio for stage, florals, lighting and print.</li>
        <li>Guest helpdesk, transport and room blocks handled end to end.</li>
      </ul>
      <div class="hero-btns" style="margin-top:0">
        <a class="btn btn--plum" href="<?= url('about') ?>">Read More</a>
        <a class="btn btn--ghost" href="<?= url('contact') ?>">Talk to a Planner</a>
      </div>
    </div>
  </div>
</section>

<!-- ==================================================== services -->
<section class="section section--sand">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Our Services</p>
      <h2>Tailored, Stress-Free Celebrations</h2>
      <p class="lead">Take everything, or just the parts you need. Each service runs on the same written process and the same on-ground discipline.</p>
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

    <div class="center" style="margin-top:46px">
      <a class="btn btn--plum" href="<?= url('services') ?>">All Services</a>
    </div>
  </div>
</section>

<!-- ==================================================== stats -->
<section class="section stats" style="padding-top:clamp(48px,6vw,78px);padding-bottom:clamp(48px,6vw,78px)">
  <div class="wrap stats-grid">
    <?php
    $stats = [
        [setting('stat_events', '650') . '+', 'Events Delivered'],
        [setting('stat_years', '12') . '+',   'Years in Business'],
        [setting('stat_cities', '24'),        'Cities & Destinations'],
        [setting('stat_rating', '4.9') . '/5','Average Client Rating'],
    ];
    foreach ($stats as [$n, $l]): ?>
      <div class="stat reveal"><strong><?= e($n) ?></strong><span><?= e($l) ?></span></div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ==================================================== portfolio -->
<?php if ($portfolios): ?>
<section class="section">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Our Work</p>
      <h2>Real Weddings, Real Families</h2>
      <p class="lead">A few of the celebrations we have designed and run — with the venues, guest counts and details intact.</p>
    </div>

    <div class="port-grid">
      <?php foreach ($portfolios as $p): ?>
        <a class="port-card reveal" href="<?= url('portfolio/' . $p['slug']) ?>">
          <img src="<?= img($p['cover_image'], $p['slug'], 'dark') ?>" alt="<?= e($p['title']) ?>" loading="lazy">
          <div class="port-meta">
            <small><?= e($p['event_type'] ?: 'Wedding') ?><?= $p['city'] ? ' · ' . e($p['city']) : '' ?></small>
            <h3><?= e($p['couple_names'] ?: $p['title']) ?></h3>
            <p><?= e($p['venue']) ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="center" style="margin-top:46px">
      <a class="btn btn--plum" href="<?= url('portfolio') ?>">View Full Portfolio</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ==================================================== gallery strip -->
<?php if ($gallery): ?>
<section class="section section--sand" style="padding-bottom:clamp(48px,6vw,80px)">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Gallery</p>
      <h2>Moments We Have Framed</h2>
    </div>
    <div class="gal-grid">
      <?php foreach ($gallery as $g): ?>
        <a class="gal-item reveal" href="<?= img($g['image']) ?>" data-lightbox="<?= img($g['image']) ?>" data-caption="<?= e($g['title']) ?>">
          <img src="<?= img($g['image'], (int) $g['id']) ?>" alt="<?= e($g['title'] ?: 'Gallery image') ?>" loading="lazy">
        </a>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:40px">
      <a class="btn btn--ghost" href="<?= url('gallery') ?>">Open Full Gallery</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ==================================================== testimonials -->
<?php if ($testimonials): ?>
<section class="section">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Client Reviews</p>
      <h2>Trusted by <?= e(setting('stat_events', '650')) ?>+ Families</h2>
    </div>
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
    <div class="center" style="margin-top:44px">
      <a class="link-more" href="<?= url('testimonials') ?>">Read all reviews</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ==================================================== blog -->
<?php if ($posts): ?>
<section class="section section--sand">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">Journal</p>
      <h2>Insights &amp; Inspiration</h2>
    </div>
    <div class="blog-grid">
      <?php foreach ($posts as $p): ?>
        <article class="blog-card reveal">
          <a class="blog-thumb" href="<?= url('blog/' . $p['slug']) ?>">
            <img src="<?= img($p['image'], $p['slug']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
          </a>
          <div class="blog-body">
            <div class="blog-meta"><span><?= e(fdate($p['published_at'])) ?></span><span><?= e($p['category'] ?: 'Blog') ?></span></div>
            <h3><a href="<?= url('blog/' . $p['slug']) ?>"><?= e($p['title']) ?></a></h3>
            <p><?= e($p['excerpt'] ?: excerpt($p['content'])) ?></p>
            <a class="link-more" href="<?= url('blog/' . $p['slug']) ?>">Read article</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ==================================================== baraat band -->
<?php require VIEW_DIR . '/partials/baraat.php'; ?>

<!-- ==================================================== faq + enquiry -->
<section class="section">
  <div class="wrap contact-grid">
    <div class="reveal">
      <p class="eyebrow">Good to Know</p>
      <h2>Questions Couples Ask Us First</h2>
      <div class="faq-list" style="margin-top:28px">
        <?php foreach ($faqs as $i => $f): ?>
          <div class="faq-item<?= $i === 0 ? ' is-open' : '' ?>">
            <button class="faq-q" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($f['question']) ?></button>
            <div class="faq-a"><?= e($f['answer']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="reveal">
      <?php
      $formTitle = 'Request a Proposal';
      $formNote  = 'Share your date and guest count — we will come back with venue options and a realistic budget.';
      $backRoute = '';
      require VIEW_DIR . '/partials/enquiry-form.php';
      ?>
    </div>
  </div>
</section>
