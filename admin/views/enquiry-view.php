<?php /** @var array $enq */ ?>

<div class="grid">
  <div class="col-8">
    <div class="panel">
      <div class="panel-head">
        <h2><?= e($enq['name']) ?></h2>
        <div class="right">
          <span class="badge badge-<?= e($enq['status']) ?>"><?= e(ucfirst($enq['status'])) ?></span>
          <a class="btn btn-light btn-sm" href="<?= url('admin/enquiries') ?>">← All enquiries</a>
        </div>
      </div>
      <div class="panel-body">
        <dl class="dl">
          <dt>Phone</dt><dd><a href="tel:<?= e($enq['phone']) ?>"><?= e($enq['phone']) ?></a></dd>
          <dt>Email</dt><dd><?= $enq['email'] ? '<a href="mailto:' . e($enq['email']) . '">' . e($enq['email']) . '</a>' : '—' ?></dd>
          <dt>Event type</dt><dd><?= e($enq['event_type'] ?: '—') ?></dd>
          <dt>Event date</dt><dd><?= e(fdate($enq['event_date']) ?: '—') ?></dd>
          <dt>City / venue</dt><dd><?= e($enq['city'] ?: '—') ?></dd>
          <dt>Budget</dt><dd><?= e($enq['budget'] ?: '—') ?></dd>
          <dt>Message</dt><dd><?= nl2br(e($enq['message'] ?: '—')) ?></dd>
          <dt>Received</dt><dd><?= e(fdate($enq['created_at'], 'd M Y, H:i')) ?></dd>
          <dt>Came from</dt><dd><?= e($enq['source'] ?: 'website') ?><?= $enq['ip'] ? ' <span class="muted">(' . e($enq['ip']) . ')</span>' : '' ?></dd>
        </dl>
      </div>
    </div>
  </div>

  <div class="col-4">
    <div class="panel">
      <div class="panel-head"><h2>Update status</h2></div>
      <div class="panel-body" style="display:grid;gap:9px">
        <?php foreach (['new' => 'New', 'contacted' => 'Contacted', 'booked' => 'Booked', 'closed' => 'Closed'] as $k => $l): ?>
          <form method="post" action="<?= url('admin/enquiries/status/' . (int) $enq['id']) ?>">
            <?= csrfField() ?>
            <input type="hidden" name="status" value="<?= e($k) ?>">
            <button class="btn <?= $enq['status'] === $k ? 'btn-dark' : 'btn-light' ?>" type="submit" style="width:100%;justify-content:center">
              <?= e($l) ?><?= $enq['status'] === $k ? ' — current' : '' ?>
            </button>
          </form>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-head"><h2>Reply</h2></div>
      <div class="panel-body" style="display:grid;gap:9px">
        <a class="btn btn-primary" style="justify-content:center"
           href="https://wa.me/<?= e(preg_replace('/\D+/', '', $enq['phone']) ?? '') ?>?text=<?= rawurlencode('Hello ' . $enq['name'] . ', thank you for contacting ' . setting('site_name') . '.') ?>"
           target="_blank" rel="noopener">WhatsApp</a>
        <a class="btn btn-light" style="justify-content:center" href="tel:<?= e($enq['phone']) ?>">Call now</a>
        <?php if ($enq['email']): ?>
          <a class="btn btn-light" style="justify-content:center"
             href="mailto:<?= e($enq['email']) ?>?subject=<?= rawurlencode('Your enquiry — ' . setting('site_name')) ?>">Send email</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="panel">
      <div class="panel-body">
        <form method="post" action="<?= url('admin/enquiries/delete/' . (int) $enq['id']) ?>"
              data-confirm="Delete this enquiry permanently? This cannot be undone.">
          <?= csrfField() ?>
          <button class="btn btn-danger" type="submit" style="width:100%;justify-content:center">Delete enquiry</button>
        </form>
      </div>
    </div>
  </div>
</div>
