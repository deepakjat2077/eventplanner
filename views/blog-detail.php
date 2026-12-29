<?php /** @var array $post @var array $recent */ ?>

<section class="section">
  <div class="wrap article">
    <article class="article-body reveal">
      <?php if ($post['image']): ?>
        <img class="article-cover" src="<?= img($post['image']) ?>" alt="<?= e($post['title']) ?>">
      <?php endif; ?>

      <div class="blog-meta" style="margin-bottom:18px">
        <span><?= e(fdate($post['published_at'])) ?></span>
        <span><?= e($post['category'] ?: 'Blog') ?></span>
        <span><?= e($post['author'] ?: setting('site_name')) ?></span>
      </div>

      <?php if ($post['excerpt']): ?><p class="lead"><?= e($post['excerpt']) ?></p><?php endif; ?>

      <?= $post['content'] ?: '' ?>

      <div class="hero-btns" style="border-top:1px solid var(--line);padding-top:32px;margin-top:44px">
        <a class="btn btn--gold" href="<?= url('contact') ?>">Plan My Wedding</a>
        <a class="btn btn--ghost" href="<?= url('blog') ?>">All Articles</a>
      </div>
    </article>

    <aside class="sidebar">
      <?php if ($recent): ?>
      <div class="side-box">
        <h3>Recent Articles</h3>
        <ul class="side-list">
          <?php foreach ($recent as $r): ?>
            <li>
              <img src="<?= img($r['image'], $r['slug']) ?>" alt="" loading="lazy">
              <div>
                <a href="<?= url('blog/' . $r['slug']) ?>"><?= e($r['title']) ?></a>
                <time><?= e(fdate($r['published_at'])) ?></time>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>

      <div class="side-box side-cta">
        <h3>Free Consultation</h3>
        <p>Thirty minutes with a planner, no obligation.</p>
        <a class="btn btn--gold btn--sm" href="<?= url('contact') ?>">Book a Call</a>
      </div>
    </aside>
  </div>
</section>
