<?php /** @var array $faqs */ ?>

<section class="section">
  <div class="wrap">
    <div class="section-head center">
      <p class="eyebrow">FAQ</p>
      <h2>Answers Before You Ask</h2>
    </div>

    <div class="faq-list">
      <?php foreach ($faqs as $i => $f): ?>
        <div class="faq-item<?= $i === 0 ? ' is-open' : '' ?>">
          <button class="faq-q" type="button" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($f['question']) ?></button>
          <div class="faq-a"><?= e($f['answer']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="center" style="margin-top:48px">
      <p class="lead">Still have a question?</p>
      <a class="btn btn--gold" href="<?= url('contact') ?>">Ask Us Directly</a>
    </div>
  </div>
</section>

<?php if ($faqs): ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn ($f) => [
        '@type' => 'Question',
        'name'  => $f['question'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
    ], $faqs),
], JSON_UNESCAPED_SLASHES) ?>
</script>
<?php endif; ?>
