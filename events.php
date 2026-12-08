<?php
$title = 'Events'; $active = 'events';
require_once __DIR__ . '/../includes/admin_header.php';

$q = trim($_GET['q'] ?? ''); $status = $_GET['status'] ?? '';
$sql = EVENT_SELECT . " WHERE 1=1"; $args = [];
if ($q !== '') { $sql .= " AND (e.title LIKE ? OR e.location LIKE ?)"; array_push($args, "%$q%", "%$q%"); }
if (in_array($status, ['draft', 'published'], true)) { $sql .= " AND e.status = ?"; $args[] = $status; }
$st = $pdo->prepare($sql . " ORDER BY e.event_date DESC"); $st->execute($args); $events = $st->fetchAll();
?>
<header><h1>Events</h1><a class="btn btn-green" href="<?= url('admin/event_form.php') ?>">New event</a></header>
<?php flash_show(); ?>
<form class="toolbar" method="get">
  <input class="input grow" name="q" value="<?= e($q) ?>" placeholder="Search title or venue" aria-label="Search">
  <select name="status" aria-label="Status"><option value="">All statuses</option><option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option><option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option></select>
  <button class="btn btn-ghost">Filter</button>
</form>
<div class="panel"><div class="table-wrap">
<?php if ($events): ?>
<table>
  <thead><tr><th>Event</th><th>Date</th><th>Venue</th><th>Registered</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($events as $ev): $past = $ev['event_date'] < date('Y-m-d'); ?>
    <tr>
      <td><b><?= e($ev['title']) ?></b><br><small class="muted"><?= e($ev['category']) ?></small></td>
      <td><?= fmt_date($ev['event_date']) ?><?= $past ? '<br><small class="muted">Past</small>' : '' ?></td>
      <td><?= e($ev['location']) ?></td>
      <td><?= (int)$ev['taken'] ?><?= $ev['capacity'] ? ' / ' . (int)$ev['capacity'] : '' ?></td>
      <td><span class="badge <?= $ev['status'] === 'published' ? 'ok' : 'warn' ?>"><?= ucfirst($ev['status']) ?></span></td>
      <td><div class="actions">
        <a class="btn btn-ghost btn-sm" href="<?= url('admin/event_form.php?id=' . (int)$ev['id']) ?>">Edit</a>
        <a class="btn btn-ghost btn-sm" href="<?= url('admin/registrations.php?event=' . (int)$ev['id']) ?>">Attendees</a>
        <form method="post" action="<?= url('admin/action.php') ?>"><?= csrf_field() ?><input type="hidden" name="do" value="toggle_status"><input type="hidden" name="id" value="<?= (int)$ev['id'] ?>">
          <button class="btn btn-ghost btn-sm"><?= $ev['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button></form>
        <form method="post" action="<?= url('admin/action.php') ?>" data-confirm="Delete this event and all its registrations? This cannot be undone."><?= csrf_field() ?><input type="hidden" name="do" value="delete_event"><input type="hidden" name="id" value="<?= (int)$ev['id'] ?>">
          <button class="btn btn-danger btn-sm">Delete</button></form>
      </div></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php else: ?><div class="empty"><strong>No events found</strong>Create your first event or clear the filters.</div><?php endif; ?>
</div></div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
