<?php /** @var array $counts, $recent, $byMonth @var int $newEnq, $allEnq, $subs */ ?>

<div class="cards">
  <div class="card card--accent">
    <span class="ic">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 5h16v14H4z"/><path d="M4 9h16"/></svg>
    </span>
    <div><strong><?= $newEnq ?></strong><span>New enquiries</span></div>
  </div>
  <div class="card">
    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg></span>
    <div><strong><?= $allEnq ?></strong><span>Total enquiries</span></div>
  </div>
  <div class="card">
    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M3 18l5-4 4 3 3-2 6 5"/></svg></span>
    <div><strong><?= $counts['galleries'] ?></strong><span>Gallery photos</span></div>
  </div>
  <div class="card">
    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 4h16v16H4z"/><path d="M8 9h8M8 13h5"/></svg></span>
    <div><strong><?= $counts['posts'] ?></strong><span>Blog posts</span></div>
  </div>
  <div class="card">
    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 3l2.5 5.5L20 9l-4 4 1 6-5-3-5 3 1-6-4-4 5.5-.5z"/></svg></span>
    <div><strong><?= $counts['testimonials'] ?></strong><span>Testimonials</span></div>
  </div>
  <div class="card">
    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 7h16v12H4z"/><path d="M9 7V5h6v2"/></svg></span>
    <div><strong><?= $counts['portfolios'] ?></strong><span>Portfolio projects</span></div>
  </div>
  <div class="card">
    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/></svg></span>
    <div><strong><?= $counts['team'] ?></strong><span>Team members</span></div>
  </div>
  <div class="card">
    <span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 7l9 6 9-6"/><rect x="3" y="5" width="18" height="14" rx="2"/></svg></span>
    <div><strong><?= $subs ?></strong><span>Newsletter subscribers</span></div>
  </div>
</div>

<div class="panel">
  <div class="panel-head">
    <h2>Latest enquiries</h2>
    <div class="right">
      <a class="btn btn-light btn-sm" href="<?= url('admin/enquiries/export') ?>">Export CSV</a>
      <a class="btn btn-dark btn-sm" href="<?= url('admin/enquiries') ?>">View all</a>
    </div>
  </div>

  <?php if (!$recent): ?>
    <div class="empty">No enquiries have come in yet.</div>
  <?php else: ?>
    <div class="tbl-wrap">
      <table class="tbl">
        <thead><tr>
          <th>Name</th><th>Phone</th><th>Event</th><th>Date</th><th>City</th><th>Status</th><th>Received</th><th></th>
        </tr></thead>
        <tbody>
        <?php foreach ($recent as $r): ?>
          <tr>
            <td class="t-title"><?= e($r['name']) ?></td>
            <td><a href="tel:<?= e($r['phone']) ?>"><?= e($r['phone']) ?></a></td>
            <td><?= e($r['event_type'] ?: '—') ?></td>
            <td><?= e(fdate($r['event_date']) ?: '—') ?></td>
            <td><?= e($r['city'] ?: '—') ?></td>
            <td><span class="badge badge-<?= e($r['status']) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
            <td class="muted"><?= e(fdate($r['created_at'], 'd M, H:i')) ?></td>
            <td class="acts"><a class="btn btn-light btn-sm" href="<?= url('admin/enquiries/view/' . $r['id']) ?>">Open</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php if ($byMonth): ?>
<div class="panel">
  <div class="panel-head"><h2>Enquiries per month</h2></div>
  <div class="panel-body">
    <?php $max = max(array_map(static fn ($r) => (int) $r['c'], $byMonth)) ?: 1; ?>
    <div style="display:grid;gap:10px">
      <?php foreach (array_reverse($byMonth) as $m): ?>
        <div style="display:flex;align-items:center;gap:14px">
          <span style="width:84px;font-size:.82rem"><?= e(fdate($m['m'] . '-01', 'M Y')) ?></span>
          <span style="flex:1;background:#f1f3f6;border-radius:4px;height:22px;overflow:hidden">
            <span style="display:block;height:100%;width:<?= (int) round((int) $m['c'] / $max * 100) ?>%;background:var(--a-gold)"></span>
          </span>
          <strong style="width:34px;text-align:right;color:var(--a-ink)"><?= (int) $m['c'] ?></strong>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="panel">
  <div class="panel-head"><h2>Quick actions</h2></div>
  <div class="panel-body" style="display:flex;gap:10px;flex-wrap:wrap">
    <a class="btn btn-primary" href="<?= url('admin/portfolios/create') ?>">+ Add portfolio project</a>
    <a class="btn btn-light" href="<?= url('admin/galleries/create') ?>">+ Add gallery photo</a>
    <a class="btn btn-light" href="<?= url('admin/posts/create') ?>">+ Write a blog post</a>
    <a class="btn btn-light" href="<?= url('admin/testimonials/create') ?>">+ Add testimonial</a>
    <?php if (Auth::isSuper()): ?>
      <a class="btn btn-light" href="<?= url('admin/settings') ?>">Edit site settings</a>
    <?php endif; ?>
  </div>
</div>
