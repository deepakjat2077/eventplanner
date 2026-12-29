<?php
/** @var array $mod, $row, $errors @var string $modKey @var bool $isEdit */

$action = $isEdit
    ? url('admin/' . $modKey . '/edit/' . (int) $row['id'])
    : url('admin/' . $modKey . '/create');

/** Options for a select built from another table. */
function optionsFrom(array $spec): array
{
    [$table, $valueCol, $labelCol] = $spec;
    $out = [];
    foreach (Database::all("SELECT `$valueCol` AS v, `$labelCol` AS l FROM `$table` ORDER BY `$labelCol`") as $r) {
        $out[(string) $r['v']] = (string) $r['l'];
    }
    return $out;
}
?>

<form method="post" action="<?= e($action) ?>" enctype="multipart/form-data">
  <?= csrfField() ?>

  <div class="panel">
    <div class="panel-head">
      <h2><?= $isEdit ? 'Edit' : 'Add' ?> <?= e(strtolower($mod['singular'])) ?></h2>
      <div class="right"><a class="btn btn-light btn-sm" href="<?= url('admin/' . $modKey) ?>">← Back to list</a></div>
    </div>

    <div class="panel-body">
      <?php if ($errors): ?>
        <div class="alert alert-error">
          <strong>Please fix the following:</strong>
          <ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>

      <div class="grid">
        <?php foreach ($mod['fields'] as $f):
          $name  = $f['name'];
          $col   = (int) ($f['col'] ?? 12);
          $val   = $row[$name] ?? ($f['default'] ?? '');
          $req   = !empty($f['required']) ? ' required' : '';
          $id    = 'f_' . $name;
        ?>
          <div class="fld col-<?= $col ?><?= $f['type'] === 'switch' ? ' fld-switch' : '' ?>">

            <?php if ($f['type'] === 'switch'): ?>
              <input id="<?= e($id) ?>" type="checkbox" name="<?= e($name) ?>" value="1"<?= (int) $val === 1 ? ' checked' : '' ?>>
              <label for="<?= e($id) ?>"><?= e($f['label']) ?></label>

            <?php else: ?>
              <label for="<?= e($id) ?>"><?= e($f['label']) ?><?= $req ? ' *' : '' ?></label>

              <?php if ($f['type'] === 'textarea'): ?>
                <textarea id="<?= e($id) ?>" name="<?= e($name) ?>"<?= $req ?>><?= e((string) $val) ?></textarea>

              <?php elseif ($f['type'] === 'html'): ?>
                <textarea class="code" id="<?= e($id) ?>" name="<?= e($name) ?>" rows="<?= (int) ($f['rows'] ?? 12) ?>"><?= e((string) $val) ?></textarea>

              <?php elseif ($f['type'] === 'select'): ?>
                <?php $opts = $f['options'] ?? (isset($f['options_from']) ? optionsFrom($f['options_from']) : []); ?>
                <select id="<?= e($id) ?>" name="<?= e($name) ?>">
                  <option value="">— none —</option>
                  <?php foreach ($opts as $k => $label): ?>
                    <option value="<?= e((string) $k) ?>"<?= (string) $val === (string) $k ? ' selected' : '' ?>><?= e($label) ?></option>
                  <?php endforeach; ?>
                </select>

              <?php elseif ($f['type'] === 'image'): ?>
                <div class="img-field">
                  <img class="img-prev" src="<?= img(is_string($val) ? $val : null) ?>" alt="">
                  <div class="img-field-ctl">
                    <input id="<?= e($id) ?>" type="file" name="<?= e($name) ?>" accept="image/jpeg,image/png,image/webp,image/gif">
                    <span class="help">JPG, PNG, WEBP or GIF, up to <?= (int) (MAX_UPLOAD_BYTES / 1048576) ?> MB.
                      <?= !empty($f['help']) ? ' ' . $f['help'] : '' ?></span>
                    <?php if (!empty($val)): ?>
                      <label class="rm-check">
                        <input type="checkbox" name="__remove_<?= e($name) ?>" value="1"> Remove the current image
                      </label>
                    <?php endif; ?>
                  </div>
                </div>

              <?php elseif ($f['type'] === 'password'): ?>
                <input id="<?= e($id) ?>" type="password" name="<?= e($name) ?>" autocomplete="new-password">

              <?php elseif ($f['type'] === 'number'): ?>
                <input id="<?= e($id) ?>" type="number" name="<?= e($name) ?>" value="<?= e((string) $val) ?>">

              <?php elseif ($f['type'] === 'date'): ?>
                <input id="<?= e($id) ?>" type="date" name="<?= e($name) ?>" value="<?= e((string) $val) ?>">

              <?php else: ?>
                <input id="<?= e($id) ?>" type="text" name="<?= e($name) ?>" value="<?= e((string) $val) ?>"<?= $req ?> maxlength="190">
              <?php endif; ?>

              <?php if (!empty($f['help']) && $f['type'] !== 'image'): ?>
                <span class="help"><?= $f['help'] ?></span>
              <?php endif; ?>
            <?php endif; ?>

          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="form-actions">
      <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Save changes' : 'Add ' . e(strtolower($mod['singular'])) ?></button>
      <a class="btn btn-light" href="<?= url('admin/' . $modKey) ?>">Cancel</a>
      <?php
      $publicPrefix = ['posts' => 'blog', 'portfolios' => 'portfolio', 'services' => 'services'][$modKey] ?? null;
      if ($publicPrefix && $isEdit && !empty($row['slug'])): ?>
        <a class="muted" style="margin-left:auto" target="_blank" rel="noopener"
           href="<?= url($publicPrefix . '/' . $row['slug']) ?>">View on site: /<?= e($publicPrefix) ?>/<?= e($row['slug']) ?> ↗</a>
      <?php endif; ?>
    </div>
  </div>
</form>
