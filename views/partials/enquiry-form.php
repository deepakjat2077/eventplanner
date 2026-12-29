<?php
/**
 * Reusable enquiry form.
 * $formTitle, $formNote and $backRoute may be set before including.
 */
$old    = $_SESSION['_old'] ?? [];
$errs   = $_SESSION['_formerrors'] ?? [];
unset($_SESSION['_old'], $_SESSION['_formerrors']);

$eventTypes = ['Wedding', 'Destination Wedding', 'Engagement', 'Mehendi / Haldi', 'Sangeet',
               'Reception', 'Birthday / Anniversary', 'Corporate Event', 'Other'];
$budgets    = ['Under ₹10 Lakh', '₹10–25 Lakh', '₹25–40 Lakh', '₹40–60 Lakh', '₹60 Lakh+', 'Not decided yet'];
$back       = $backRoute ?? ($page['route'] ?? 'contact');
?>
<form class="contact-form" id="enquiry" method="post" action="<?= url('enquiry') ?>" novalidate>
  <?= csrfField() ?>
  <input type="hidden" name="back" value="<?= e($back) ?>">
  <input type="hidden" name="source" value="<?= e($back) ?>">
  <label class="hp" for="hpWebsite">Leave this empty</label>
  <input class="hp" id="hpWebsite" type="text" name="website" tabindex="-1" autocomplete="off">

  <?php if (!empty($formTitle)): ?><h3><?= e($formTitle) ?></h3><?php endif; ?>
  <?php if (!empty($formNote)): ?><p class="form-note" style="margin-bottom:22px"><?= e($formNote) ?></p><?php endif; ?>

  <?php if ($errs): ?>
    <div class="alert alert--error">
      <?php foreach ($errs as $er): ?><div><?= e($er) ?></div><?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div class="form-grid">
    <div class="field">
      <label for="f-name">Your Name *</label>
      <input id="f-name" type="text" name="name" required maxlength="120" value="<?= e($old['name'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="f-phone">Phone / WhatsApp *</label>
      <input id="f-phone" type="tel" name="phone" required maxlength="40" value="<?= e($old['phone'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="f-email">Email</label>
      <input id="f-email" type="email" name="email" maxlength="160" value="<?= e($old['email'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="f-type">Type of Event</label>
      <select id="f-type" name="event_type">
        <option value="">Select…</option>
        <?php foreach ($eventTypes as $t): ?>
          <option<?= ($old['event_type'] ?? '') === $t ? ' selected' : '' ?>><?= e($t) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="f-date">Event Date</label>
      <input id="f-date" type="date" name="event_date" data-future value="<?= e($old['event_date'] ?? '') ?>">
    </div>
    <div class="field">
      <label for="f-city">City / Venue</label>
      <input id="f-city" type="text" name="city" maxlength="120" value="<?= e($old['city'] ?? '') ?>">
    </div>
    <div class="field field--full">
      <label for="f-budget">Approximate Budget</label>
      <select id="f-budget" name="budget">
        <option value="">Select…</option>
        <?php foreach ($budgets as $b): ?>
          <option<?= ($old['budget'] ?? '') === $b ? ' selected' : '' ?>><?= e($b) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field field--full">
      <label for="f-msg">Tell us about your event</label>
      <textarea id="f-msg" name="message" maxlength="4000" placeholder="Guest count, functions planned, venues you like…"><?= e($old['message'] ?? '') ?></textarea>
    </div>
    <div class="field field--full">
      <button class="btn btn--gold" type="submit">Send Enquiry</button>
      <p class="form-note" style="margin:14px 0 0">We reply within one working day. Your details are never shared.</p>
    </div>
  </div>
</form>
