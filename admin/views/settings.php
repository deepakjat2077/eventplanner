<?php /** @var array $groups, $values */ ?>

<form method="post" action="<?= url('admin/settings') ?>">
  <?= csrfField() ?>

  <?php foreach ($groups as $groupName => $fields): ?>
    <div class="panel">
      <div class="panel-head"><h2><?= e($groupName) ?></h2></div>
      <div class="panel-body">
        <div class="grid">
          <?php foreach ($fields as $key => [$label, $type]): ?>
            <div class="fld col-<?= $type === 'textarea' ? 12 : 6 ?>">
              <label for="s_<?= e($key) ?>"><?= e($label) ?></label>
              <?php if ($type === 'textarea'): ?>
                <textarea id="s_<?= e($key) ?>" name="<?= e($key) ?>"><?= e((string) ($values[$key] ?? '')) ?></textarea>
              <?php else: ?>
                <input id="s_<?= e($key) ?>" type="text" name="<?= e($key) ?>" value="<?= e((string) ($values[$key] ?? '')) ?>">
              <?php endif; ?>
              <span class="help"><code><?= e($key) ?></code></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <div class="panel">
    <div class="form-actions" style="border-top:0;border-radius:var(--a-r)">
      <button class="btn btn-primary" type="submit">Save all settings</button>
      <span class="muted">These values are used across the website — header, footer, contact page and SEO tags.</span>
    </div>
  </div>
</form>
