<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (is_admin())   redirect('admin/index.php');
if (is_student()) redirect('student/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $wait = throttle_wait('admin');
    if ($wait) {
        $error = "Too many failed attempts. Try again in $wait seconds.";
    } else {
        $st = $pdo->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
        $st->execute([strtolower(trim($_POST['email'] ?? ''))]);
        $u = $st->fetch();
        if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
            throttle_clear('admin'); login_user($u);
            redirect('admin/index.php');
        }
        throttle_fail('admin');
        $error = 'Invalid administrator credentials.'; // deliberately vague
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>Staff sign-in | <?= APP_NAME ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,700;12..96,800&family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
  <script defer src="<?= url('assets/js/app.js') ?>"></script>
</head>
<body class="admin-login">
  <div>
    <div class="login-card">
      <span class="brand"><span class="brand-mark" aria-hidden="true"></span><?= APP_NAME ?></span><br>
      <span class="tag">Staff access only</span>
      <h2>Administrator sign-in</h2>
      <p class="muted">Manage events, registrations and students.</p>
      <?php flash_show(); if ($error) echo '<div class="alert alert-danger">' . e($error) . '</div>'; ?>
      <form method="post" autocomplete="off">
        <?= csrf_field() ?>
        <div class="field"><label for="email">Admin email</label><input class="input" id="email" type="email" name="email" required autofocus></div>
        <div class="field"><label for="pw">Password</label><div class="pw"><input class="input" id="pw" type="password" name="password" required><button type="button" data-reveal="pw">Show</button></div></div>
        <button class="btn btn-green btn-block">Sign in</button>
      </form>
    </div>
    <a class="back" href="<?= url('index.php') ?>">&larr; Back to CampusEvents</a>
  </div>
</body>
</html>
