<?php /** @var array $posts @var string $pager */ ?>

<section class="section">
  <div class="wrap">
    <?php if (!$posts): ?>
      <p class="center lead">No articles published yet.</p>
    <?php else: ?>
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
      <?= $pager ?>
    <?php endif; ?>
  </div>
</section>
