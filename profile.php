<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_student();

$st = $pdo->prepare("SELECT * FROM users WHERE id = ?"); $st->execute([user_id()]); $me = $st->fetch();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name  = trim($_POST['name'] ?? ''); $phone = trim($_POST['phone'] ?? '');
    $new   = $_POST['new_password'] ?? '';
    if (mb_strlen($name) < 3) $errors[] = 'Enter your full name.';
    if ($phone !== '' && !preg_match('/^[0-9+\- ]{7,20}$/', $phone)) $errors[] = 'Phone number looks invalid.';
    if ($new !== '') {
        if (!password_verify($_POST['current_password'] ?? '', $me['password'])) $errors[] = 'Current password is incorrect.';
        if (strlen($new) < 8) $errors[] = 'New password must be at least 8 characters.';
    }
    if (!$errors) {
        $pdo->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?")->execute([$name, $phone ?: null, $me['id']]);
        if ($new !== '') $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([password_hash($new, PASSWORD_DEFAULT), $me['id']]);
        $_SESSION['user']['name'] = $name;
        flash_set('success', 'Profile updated.');
        redirect('student/profile.php');
    }
    $me['name'] = $name; $me['phone'] = $phone;
}
$title = 'Profile';
include __DIR__ . '/../includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Your profile</h1><p>Keep your details up to date.</p></div></section>
<section class="content"><div class="container"><div class="panel" style="max-width:640px">
  <?php flash_show(); foreach ($errors as $er) echo '<div class="alert alert-danger">' . e($er) . '</div>'; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="row2">
      <div class="field"><label>Email</label><input class="input" value="<?= e($me['email']) ?>" disabled></div>
      <div class="field"><label>Student ID</label><input class="input" value="<?= e($me['student_no']) ?>" disabled></div>
    </div>
    <div class="row2">
      <div class="field"><label for="name">Full name</label><input class="input" id="name" name="name" required value="<?= e($me['name']) ?>"></div>
      <div class="field"><label for="phone">Phone</label><input class="input" id="phone" name="phone" value="<?= e($me['phone']) ?>"></div>
    </div>
    <h3 style="margin-top:12px">Change password</h3><p class="hint">Leave blank to keep your current password.</p>
    <div class="row2">
      <div class="field"><label for="cp">Current password</label><input class="input" id="cp" type="password" name="current_password"></div>
      <div class="field"><label for="np">New password</label><input class="input" id="np" type="password" name="new_password" minlength="8"></div>
    </div>
    <button class="btn btn-green">Save changes</button>
  </form>
</div></div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
