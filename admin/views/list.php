<?php
/** @var array $mod, $rows @var string $modKey @var int $page, $pages, $total */

/** Resolve a lookup value, e.g. a category id to its name. */
function lookupLabel(array $spec, $id): string
{
    static $cache = [];
    [$table, $col] = $spec;
    $key = $table . ':' . (string) $id;
    if (!array_key_exists($key, $cache)) {
        $cache[$key] = (string) (Database::value("SELECT `$col` FROM `$table` WHERE id = ?", [(int) $id]) ?? '');
    }
    return $cache[$key];
}
?>

<div class="panel">
  <div class="panel-head">
    <h2><?= e($mod['label']) ?> <span class="muted">(<?= $total ?>)</span></h2>
    <div class="right">
      <a class="btn btn-primary" href="<?= url('admin/' . $modKey . '/create') ?>">+ Add <?= e(strtolower($mod['singular'])) ?></a>
    </div>
  </div>

  <?php if (!$rows): ?>
    <div class="empty">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 10h8M8 14h5"/></svg>
      <p>Nothing here yet.</p>
      <a class="btn btn-primary btn-sm" href="<?= url('admin/' . $modKey . '/create') ?>">Add the first <?= e(strtolower($mod['singular'])) ?></a>
    </div>
  <?php else: ?>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <?php foreach ($mod['columns'] as $col => $meta): ?>
              <th><?= e($meta['label']) ?></th>
            <?php endforeach; ?>
            <th class="acts">Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <?php $first = true; foreach ($mod['columns'] as $col => $meta):
              $type = $meta['type'] ?? 'text';
              $val  = $r[$col] ?? null; ?>
              <td<?= $first && $type !== 'thumb' ? ' class="t-title"' : '' ?>>
                <?php
                switch ($type) {
                    case 'thumb':
                        echo '<img class="thumb" src="' . img($val) . '" alt="">';
                        break;

                    case 'status':
                        echo '<form method="post" action="' . url('admin/' . $modKey . '/toggle/' . (int) $r['id']) . '" style="display:inline">'
                           . csrfField()
                           . '<input type="hidden" name="field" value="' . e($col) . '">'
                           . '<button class="badge ' . ((int) $val === 1 ? 'badge-on' : 'badge-off') . '" '
                           . 'type="submit" style="border:0;cursor:pointer" title="Click to toggle">'
                           . ((int) $val === 1 ? 'Live' : 'Hidden') . '</button></form>';
                        break;

                    case 'date':
                        echo e(fdate($val) ?: '—');
                        break;

                    case 'datetime':
                        echo e($val ? fdate($val, 'd M Y, H:i') : 'never');
                        break;

                    case 'lookup':
                        echo e(lookupLabel($meta['lookup'], $val) ?: '—');
                        break;

                    case 'html':
                        echo e(excerpt((string) $val, 10) ?: '—');
                        break;

                    default:
                        echo e((string) ($val ?? '—'));
                }
                ?>
              </td>
            <?php $first = false; endforeach; ?>

            <td class="acts">
              <?php if (($mod['extra'] ?? '') === 'images'): ?>
                <a class="btn btn-light btn-sm" href="<?= url('admin/' . $modKey . '/images/' . (int) $r['id']) ?>">Photos</a>
              <?php endif; ?>
              <a class="btn btn-light btn-sm" href="<?= url('admin/' . $modKey . '/edit/' . (int) $r['id']) ?>">Edit</a>
              <form method="post" action="<?= url('admin/' . $modKey . '/delete/' . (int) $r['id']) ?>"
                    data-confirm="Delete this <?= e(strtolower($mod['singular'])) ?>? This cannot be undone.">
                <?= csrfField() ?>
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <?php if ($pages > 1): ?>
      <nav class="pg">
        <?php for ($i = 1; $i <= $pages; $i++): ?>
          <?php if ($i === $page): ?>
            <span class="is-current"><?= $i ?></span>
          <?php else: ?>
            <a href="<?= url('admin/' . $modKey) ?>?page=<?= $i ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</div>
