<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();
$id = (int)($_GET['id'] ?? 0);
$student = ['name'=>'','email'=>'','phone'=>'','student_no'=>''];
if ($id) {
    $st = $pdo->prepare("SELECT id,name,email,phone,student_no FROM users WHERE id=? AND role='student'");
    $st->execute([$id]); $student = $st->fetch();
    if (!$student) { flash_set('danger','Student not found.'); redirect('admin/students.php'); }
}
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    foreach (['name','email','phone','student_no'] as $k) $student[$k]=trim($_POST[$k] ?? '');
    $password=$_POST['password'] ?? '';
    if (mb_strlen($student['name'])<2) $errors[]='Enter the student name.';
    if (!filter_var($student['email'],FILTER_VALIDATE_EMAIL)) $errors[]='Enter a valid email address.';
    if ($student['student_no']==='') $errors[]='Enter the student ID.';
    if (!$id && strlen($password)<8) $errors[]='Password must be at least 8 characters.';
    if ($id && $password!=='' && strlen($password)<8) $errors[]='New password must be at least 8 characters.';
    $dup=$pdo->prepare("SELECT id FROM users WHERE (email=? OR student_no=?) AND id<>?");
    $dup->execute([$student['email'],$student['student_no'],$id]);
    if ($dup->fetch()) $errors[]='That email or student ID is already in use.';
    if (!$errors) {
        if ($id) {
            if ($password!=='') {
                $st=$pdo->prepare("UPDATE users SET name=?,email=?,phone=?,student_no=?,password=? WHERE id=? AND role='student'");
                $st->execute([$student['name'],$student['email'],$student['phone'] ?: null,$student['student_no'],password_hash($password,PASSWORD_DEFAULT),$id]);
            } else {
                $st=$pdo->prepare("UPDATE users SET name=?,email=?,phone=?,student_no=? WHERE id=? AND role='student'");
                $st->execute([$student['name'],$student['email'],$student['phone'] ?: null,$student['student_no'],$id]);
            }
        } else {
            $st=$pdo->prepare("INSERT INTO users(name,email,phone,student_no,password,role) VALUES(?,?,?,?,?,'student')");
            $st->execute([$student['name'],$student['email'],$student['phone'] ?: null,$student['student_no'],password_hash($password,PASSWORD_DEFAULT)]);
        }
        flash_set('success',$id?'Student details updated.':'Student account created.');
        redirect('admin/students.php');
    }
}
$title=$id?'Edit student':'Add student'; $active='students';
include __DIR__.'/../includes/admin_header.php';
?>
<header><h1><?= e($title) ?></h1><a class="btn btn-ghost" href="<?= url('admin/students.php') ?>">Back to students</a></header>
<div class="panel form-panel">
  <?php foreach($errors as $er): ?><div class="alert alert-danger"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="field"><label for="name">Full name</label><input class="input" id="name" name="name" required value="<?= e($student['name']) ?>"></div>
    <div class="row2">
      <div class="field"><label for="email">Email</label><input class="input" id="email" type="email" name="email" required value="<?= e($student['email']) ?>"></div>
      <div class="field"><label for="sid">Student ID</label><input class="input" id="sid" name="student_no" required value="<?= e($student['student_no']) ?>"></div>
    </div>
    <div class="row2">
      <div class="field"><label for="phone">Phone (optional)</label><input class="input" id="phone" name="phone" value="<?= e($student['phone']) ?>"></div>
      <div class="field"><label for="password"><?= $id?'New password (leave blank to keep current)':'Initial password' ?></label><input class="input" id="password" type="password" name="password" <?= $id?'':'required' ?> minlength="8" autocomplete="new-password"></div>
    </div>
    <button class="btn btn-green"><?= $id?'Save changes':'Create student' ?></button>
  </form>
</div>
<?php include __DIR__.'/../includes/admin_footer.php'; ?>
