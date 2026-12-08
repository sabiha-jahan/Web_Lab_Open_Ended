<?php
require_once 'includes/bootstrap.php';
if (is_student()) redirect('student/dashboard.php');

$errors = []; $f = ['name' => '', 'email' => '', 'student_no' => '', 'phone' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($f as $k => $_) $f[$k] = trim($_POST[$k] ?? '');
    $f['email'] = strtolower($f['email']);
    $pw = $_POST['password'] ?? '';

    if (mb_strlen($f['name']) < 3)                          $errors[] = 'Enter your full name.';
    if (!filter_var($f['email'], FILTER_VALIDATE_EMAIL))    $errors[] = 'Enter a valid email address.';
    if (!preg_match('/^[A-Za-z0-9-]{4,20}$/', $f['student_no'])) $errors[] = 'Student ID must be 4 to 20 letters, digits or dashes.';
    if ($f['phone'] !== '' && !preg_match('/^[0-9+\- ]{7,20}$/', $f['phone'])) $errors[] = 'Phone number looks invalid.';
    if (strlen($pw) < 8)                                    $errors[] = 'Password must be at least 8 characters.';
    if ($pw !== ($_POST['confirm'] ?? ''))                  $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $st = $pdo->prepare("SELECT 1 FROM users WHERE email = ? OR student_no = ?");
        $st->execute([$f['email'], $f['student_no']]);
        if ($st->fetch()) $errors[] = 'An account with this email or student ID already exists.';
    }
    if (!$errors) {
        $pdo->prepare("INSERT INTO users(name,email,phone,student_no,password,role) VALUES(?,?,?,?,?,'student')")
            ->execute([$f['name'], $f['email'], $f['phone'] ?: null, $f['student_no'], password_hash($pw, PASSWORD_DEFAULT)]);
        flash_set('success', 'Account created. You can log in now.');
        redirect('login.php');
    }
}
$title = 'Create account';
include 'includes/header.php';
?>
<section class="auth">
  <div class="auth-side">
    <h1 style="font-size:clamp(2rem,4vw,3rem)">Join your campus community.</h1>
    <p>One student account lets you register for events, track them and cancel when plans change.</p>
  </div>
  <div class="auth-form"><div>
    <h2>Create student account</h2>
    <?php foreach ($errors as $er) echo '<div class="alert alert-danger">' . e($er) . '</div>'; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="field"><label for="name">Full name</label><input class="input" id="name" name="name" required value="<?= e($f['name']) ?>"></div>
      <div class="field"><label for="email">University email</label><input class="input" id="email" type="email" name="email" required value="<?= e($f['email']) ?>"></div>
      <div class="row2">
        <div class="field"><label for="sid">Student ID</label><input class="input" id="sid" name="student_no" required value="<?= e($f['student_no']) ?>"></div>
        <div class="field"><label for="ph">Phone (optional)</label><input class="input" id="ph" name="phone" value="<?= e($f['phone']) ?>"></div>
      </div>
      <div class="row2">
        <div class="field"><label for="pw">Password</label><input class="input" id="pw" type="password" name="password" minlength="8" required><p class="hint">At least 8 characters</p></div>
        <div class="field"><label for="cf">Confirm password</label><input class="input" id="cf" type="password" name="confirm" minlength="8" required></div>
      </div>
      <button class="btn btn-green btn-block">Create account</button>
    </form>
    <p style="margin-top:20px">Already registered? <a class="link" href="<?= url('login.php') ?>">Log in</a></p>
  </div></div>
</section>
<?php include 'includes/footer.php'; ?>
