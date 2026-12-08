<?php
$title = 'Registrations'; $active = 'registrations';
require_once __DIR__ . '/../includes/admin_header.php';

$eid = (int)($_GET['event'] ?? 0); $status = $_GET['status'] ?? ''; $q = trim($_GET['q'] ?? '');
$sql = "FROM registrations r JOIN users u ON u.id = r.student_id JOIN events e ON e.id = r.event_id WHERE 1=1"; $args = [];
if ($eid)    { $sql .= " AND r.event_id = ?"; $args[] = $eid; }
if (in_array($status, ['registered', 'cancelled'], true)) { $sql .= " AND r.status = ?"; $args[] = $status; }
if ($q !== '') { $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.student_no LIKE ?)"; array_push($args, "%$q%", "%$q%", "%$q%"); }
$st = $pdo->prepare("SELECT r.id, r.status, r.registered_at, u.name, u.email, u.student_no, e.title, e.event_date $sql ORDER BY r.registered_at DESC");
$st->execute($args); $rows = $st->fetchAll();
$events = $pdo->query("SELECT id, title FROM events ORDER BY event_date DESC")->fetchAll();
$export = http_build_query(array_filter(['event' => $eid, 'status' => $status, 'q' => $q]));
?>
<header><h1>Registrations</h1><a class="btn btn-ghost" href="<?= url('admin/export.php?' . $export) ?>">Export CSV</a></header>
<?php flash_show(); ?>
<form class="toolbar" method="get">
  <input class="input grow" name="q" value="<?= e($q) ?>" placeholder="Search name, email or student ID" aria-label="Search">
  <select name="event" aria-label="Event"><option value="">All events</option>
    <?php foreach ($events as $ev): ?><option value="<?= (int)$ev['id'] ?>" <?= $eid === (int)$ev['id'] ? 'selected' : '' ?>><?= e($ev['title']) ?></option><?php endforeach; ?></select>
  <select name="status" aria-label="Status"><option value="">Any status</option><option value="registered" <?= $status === 'registered' ? 'selected' : '' ?>>Registered</option><option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Cancelled</option></select>
  <button class="btn btn-ghost">Filter</button>
</form>
<div class="panel"><div class="table-wrap">
<?php if ($rows): ?>
<p class="muted" style="margin:0 0 8px"><?= count($rows) ?> record<?= count($rows) === 1 ? '' : 's' ?></p>
<table>
  <thead><tr><th>Student</th><th>Student ID</th><th>Event</th><th>Registered</th><th>Status</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td><b><?= e($r['name']) ?></b><br><small class="muted"><?= e($r['email']) ?></small></td>
      <td><?= e($r['student_no']) ?></td>
      <td><?= e($r['title']) ?><br><small class="muted"><?= fmt_date($r['event_date']) ?></small></td>
      <td><?= date('M j, Y g:i A', strtotime($r['registered_at'])) ?></td>
      <td><span class="badge <?= $r['status'] === 'registered' ? 'ok' : 'off' ?>"><?= ucfirst($r['status']) ?></span></td>
      <td>
        <?php if ($r['status'] === 'registered'): ?>
        <form method="post" action="<?= url('admin/action.php') ?>" data-confirm="Cancel this student's registration?"><?= csrf_field() ?><input type="hidden" name="do" value="cancel_reg"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm">Cancel</button></form>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?><div class="empty"><strong>No registrations found</strong>Try changing the filters.</div><?php endif; ?>
</div></div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
