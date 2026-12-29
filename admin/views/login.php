<?php /** @var ?string $error */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Sign in — Admin</title>
<link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/admin.css') ?>?v=1">
</head>
<body>
<div class="login-wrap">
  <form class="login-card" method="post" action="<?= url('admin/login') ?>">
    <?= csrfField() ?>

    <svg class="mark" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2">
      <circle cx="19" cy="29" r="10"/><circle cx="29" cy="29" r="10"/>
      <path d="M24 7l3.4 7h-6.8z" fill="currentColor" stroke="none"/>
    </svg>

    <h1><?= e(setting('site_name')) ?></h1>
    <p class="sub">Sign in to the control panel</p>

    <?php foreach (takeFlash() as $f): ?>
      <div class="alert alert-<?= $f['type'] === 'error' ? 'error' : 'success' ?>"><?= e($f['msg']) ?></div>
    <?php endforeach; ?>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="fld">
      <label for="email">Email address</label>
      <input id="email" type="email" name="email" required autofocus autocomplete="username"
             value="<?= e((string) ($_POST['email'] ?? '')) ?>">
    </div>
    <div class="fld">
      <label for="password">Password</label>
      <input id="password" type="password" name="password" required autocomplete="current-password">
    </div>

    <button class="btn btn-primary" type="submit">Sign in</button>

    <a class="login-back" href="<?= url('') ?>">← Back to website</a>
  </form>
</div>
</body>
</html>
