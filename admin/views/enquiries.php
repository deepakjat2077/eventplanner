<?php /** @var array $rows @var int $total, $page, $pages @var string $filter, $q */ ?>

<div class="panel">
  <div class="panel-head">
    <nav class="filters">
      <a class="<?= $filter === '' ? 'is-active' : '' ?>" href="<?= url('admin/enquiries') ?>">All (<?= $total ?>)</a>
      <?php foreach (['new' => 'New', 'contacted' => 'Contacted', 'booked' => 'Booked', 'closed' => 'Closed'] as $k => $l): ?>
        <a class="<?= $filter === $k ? 'is-active' : '' ?>" href="<?= url('admin/enquiries') ?>?status=<?= $k ?>"><?= e($l) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="right">
      <form class="search" method="get" action="<?= url('admin/enquiries') ?>">
        <?php if ($filter !== ''): ?><input type="hidden" name="status" value="<?= e($filter) ?>"><?php endif; ?>
        <input type="search" name="q" placeholder="Name, phone, email, city" value="<?= e($q) ?>">
        <button class="btn btn-light btn-sm" type="submit">Search</button>
      </form>
      <a class="btn btn-dark btn-sm" href="<?= url('admin/enquiries/export') ?>">Export CSV</a>
    </div>
  </div>

  <?php if (!$rows): ?>
    <div class="empty">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
      <p>No enquiries match this view.</p>
    </div>
  <?php else: ?>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr>
          <th>Name</th><th>Phone</th><th>Event</th><th>Event date</th><th>City</th>
          <th>Budget</th><th>Status</th><th>Received</th><th class="acts">Actions</th>
        </tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="t-title"><?= e($r['name']) ?><?php if ($r['email']): ?><br><small class="muted"><?= e($r['email']) ?></small><?php endif; ?></td>
            <td><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a></td>
            <td><?= e($r['event_type'] ?: '—') ?></td>
            <td><?= e(fdate($r['event_date']) ?: '—') ?></td>
            <td><?= e($r['city'] ?: '—') ?></td>
            <td><?= e($r['budget'] ?: '—') ?></td>
            <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
            <td class="muted"><?= e(fdate($r['created_at'], 'd M Y, H:i')) ?></td>
            <td class="acts">
              <a class="btn btn-light btn-sm" href="<?= url('admin/enquiries/view/' . (int) $r['id']) ?>">Open</a>
              <form method="post" action="<?= url('admin/enquiries/delete/' . (int) $r['id']) ?>"
                    data-confirm="Delete this enquiry permanently?">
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
        <?php for ($i = 1; $i <= $pages; $i++):
          $qs = http_build_query(array_filter(['status' => $filter, 'q' => $q, 'page' => $i])); ?>
          <?php if ($i === $page): ?>
            <span class="is-current"><?= $i ?></span>
          <?php else: ?>
            <a href="<?= url('admin/enquiries') ?>?<?= e($qs) ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</div>
