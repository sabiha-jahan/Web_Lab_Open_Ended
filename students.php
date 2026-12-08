<?php
$title = 'Students'; $active = 'students';
require_once __DIR__ . '/../includes/admin_header.php';

$q = trim($_GET['q'] ?? ''); $args = [];
$sql = "SELECT u.*, (SELECT COUNT(*) FROM registrations r WHERE r.student_id = u.id AND r.status='registered') AS regs FROM users u WHERE u.role='student'";
if ($q !== '') { $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.student_no LIKE ?)"; array_push($args, "%$q%", "%$q%", "%$q%"); }
$st = $pdo->prepare($sql . " ORDER BY u.created_at DESC"); $st->execute($args); $rows = $st->fetchAll();
?>
<header><h1>Students</h1><a class="btn btn-green" href="<?= url('admin/student_form.php') ?>">Add student</a></header>
<?php flash_show(); ?>
<form class="toolbar" method="get">
  <input class="input grow" name="q" value="<?= e($q) ?>" placeholder="Search name, email or student ID" aria-label="Search"><button class="btn btn-ghost">Search</button>
</form>
<div class="panel"><div class="table-wrap">
<?php if ($rows): ?>
<table>
  <thead><tr><th>Student</th><th>Student ID</th><th>Phone</th><th>Active registrations</th><th>Joined</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><span class="avatar" style="margin-right:10px"><?= e(initials($r['name'])) ?></span><b><?= e($r['name']) ?></b><br><small class="muted" style="margin-left:48px"><?= e($r['email']) ?></small></td>
      <td><?= e($r['student_no']) ?></td><td><?= e($r['phone'] ?: '-') ?></td><td><?= (int)$r['regs'] ?></td><td><?= date('M j, Y', strtotime($r['created_at'])) ?></td>
      <td><div class="actions"><a class="btn btn-ghost btn-sm" href="<?= url('admin/student_form.php?id=' . (int)$r['id']) ?>">Edit</a><form method="post" action="<?= url('admin/action.php') ?>" data-confirm="Delete this student account and all of their registrations?"><?= csrf_field() ?><input type="hidden" name="do" value="delete_student"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?><div class="empty"><strong>No students found</strong></div><?php endif; ?>
</div></div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
