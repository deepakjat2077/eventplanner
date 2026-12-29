<?php /** @var array $me */ ?>

<form method="post" action="<?= url('admin/profile') ?>">
  <?= csrfField() ?>

  <div class="panel" style="max-width:640px">
    <div class="panel-head"><h2>My profile</h2></div>
    <div class="panel-body">
      <div class="grid">
        <div class="fld col-12">
          <label for="p_name">Name</label>
          <input id="p_name" type="text" name="name" value="<?= e($me['name']) ?>" required>
        </div>
        <div class="fld col-12">
          <label>Email address</label>
          <input type="text" value="<?= e($me['email']) ?>" disabled>
          <span class="help">A super admin can change this under Admin Users.</span>
        </div>
        <div class="fld col-12">
          <label>Role</label>
          <input type="text" value="<?= e($me['role'] === 'super' ? 'Super admin' : 'Editor') ?>" disabled>
        </div>
      </div>

      <hr style="border:0;border-top:1px solid var(--a-line);margin:24px 0">
      <h3>Change password</h3>
      <p class="muted" style="margin-top:0">Leave these empty to keep your current password.</p>

      <div class="grid">
        <div class="fld col-6">
          <label for="p_cur">Current password</label>
          <input id="p_cur" type="password" name="current_password" autocomplete="current-password">
        </div>
        <div class="fld col-6">
          <label for="p_new">New password</label>
          <input id="p_new" type="password" name="new_password" autocomplete="new-password">
          <span class="help">At least 8 characters.</span>
        </div>
      </div>
    </div>
    <div class="form-actions">
      <button class="btn btn-primary" type="submit">Save</button>
      <span class="muted">Last signed in: <?= e($me['last_login'] ? fdate($me['last_login'], 'd M Y, H:i') : 'never') ?></span>
    </div>
  </div>
</form>
