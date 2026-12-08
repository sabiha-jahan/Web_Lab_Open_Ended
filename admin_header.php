<?php
// Admin layout (sidebar). Set $title and $active ('dashboard','events','registrations','students') first.
require_once __DIR__ . '/bootstrap.php';
require_admin();
$title = $title ?? 'Admin'; $active = $active ?? '';
$nav = [
  'dashboard'     => ['admin/index.php',         'Dashboard'],
  'events'        => ['admin/events.php',        'Events'],
  'registrations' => ['admin/registrations.php', 'Registrations'],
  'students'      => ['admin/students.php',      'Students'],
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= e($title) ?> | Admin | <?= APP_NAME ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
  <script defer src="<?= url('assets/js/app.js') ?>"></script>
</head>
<body class="admin">
<aside class="sidebar">
  <a class="brand" href="<?= url('admin/index.php') ?>"><span class="brand-mark" aria-hidden="true"></span><?= APP_NAME ?></a>
  <small class="sb-label">Administration</small>
  <nav>
    <?php foreach ($nav as $k => [$href, $label]): ?>
      <a href="<?= url($href) ?>" class="<?= $active === $k ? 'on' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="sb-foot">
    <a href="<?= url('index.php') ?>" target="_blank" rel="noopener">View public site</a>
    <div class="me"><span class="avatar"><?= e(initials(user()['name'])) ?></span><div><b><?= e(user()['name']) ?></b><br><a href="<?= url('logout.php') ?>">Log out</a></div></div>
  </div>
</aside>
<main class="admin-main" id="main">
