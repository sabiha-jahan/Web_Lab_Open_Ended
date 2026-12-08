<?php
// Public + student layout. Set $title (and optionally $bodyClass) before including.
require_once __DIR__ . '/bootstrap.php';
$title = $title ?? 'Home';
$bodyClass = $bodyClass ?? '';
$current = basename($_SERVER['SCRIPT_NAME']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> | <?= APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
  <?php if (!empty($adminPage)): ?><link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>"><?php endif; ?>
  <script defer src="<?= url('assets/js/app.js') ?>"></script>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip" href="#main">Skip to content</a>
<header class="topbar">
  <div class="container bar">
    <a class="brand" href="<?= url('index.php') ?>"><span class="brand-mark" aria-hidden="true"></span><?= APP_NAME ?></a>
    <button class="menu-toggle" aria-label="Menu" aria-expanded="false">Menu</button>
    <nav class="nav" id="nav">
      <a href="<?= url('index.php') ?>" class="<?= $current === 'index.php' ? 'on' : '' ?>">Home</a>
      <a href="<?= url('events.php') ?>" class="<?= in_array($current, ['events.php','event.php']) ? 'on' : '' ?>">Events</a>
      <?php if (is_student()): ?>
        <a href="<?= url('student/dashboard.php') ?>" class="<?= $current === 'dashboard.php' ? 'on' : '' ?>">My registrations</a>
        <a href="<?= url('student/profile.php') ?>" class="<?= $current === 'profile.php' ? 'on' : '' ?>">Profile</a>
        <a class="btn btn-line btn-sm" href="<?= url('logout.php') ?>">Log out</a>
      <?php elseif (is_admin()): ?>
        <a class="btn btn-solid btn-sm" href="<?= url('admin/index.php') ?>">Admin panel</a>
      <?php else: ?>
        <a href="<?= url('login.php') ?>">Log in</a>
        <a href="<?= url('admin/login.php') ?>">Staff</a>
        <a class="btn btn-solid btn-sm" href="<?= url('register.php') ?>">Create account</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main id="main">
