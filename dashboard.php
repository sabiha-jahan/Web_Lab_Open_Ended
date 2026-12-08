<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_student();

$st = $pdo->prepare("SELECT r.status AS reg_status, r.registered_at, e.*, c.name AS category
    FROM registrations r JOIN events e ON e.id = r.event_id JOIN categories c ON c.id = e.category_id
    WHERE r.student_id = ? ORDER BY e.event_date DESC");
$st->execute([user_id()]);
$rows = $st->fetchAll();
$today = date('Y-m-d');
$active   = array_filter($rows, fn($r) => $r['reg_status'] === 'registered' && $r['event_date'] >= $today);
$attended = array_filter($rows, fn($r) => $r['reg_status'] === 'registered' && $r['event_date'] <  $today);
$cancel   = array_filter($rows, fn($r) => $r['reg_status'] === 'cancelled');

$title = 'My registrations';
include __DIR__ . '/../includes/header.php';
?>
<section class="page-head"><div class="container"><h1>Hi, <?= e(explode(' ', user()['name'])[0]) ?></h1><p>Your registrations at a glance.</p></div></section>
<section class="content"><div class="container">
  <?php flash_show(); ?>
  <div class="stats">
    <div class="stat"><b><?= count($active) ?></b><span>Upcoming events</span></div>
    <div class="stat"><b><?= count($attended) ?></b><span>Past events</span></div>
    <div class="stat"><b><?= count($cancel) ?></b><span>Cancelled</span></div>
  </div>
  <div class="panel">
    <div class="section-head" style="margin-bottom:10px"><h2 style="margin:0">All registrations</h2><a class="btn btn-green btn-sm" href="<?= url('events.php') ?>">Find more events</a></div>
    <?php if ($rows): ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Event</th><th>When</th><th>Venue</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r):
        $isPast = $r['event_date'] < $today;
        [$cls, $label] = $r['reg_status'] === 'cancelled' ? ['off', 'Cancelled'] : ($isPast ? ['', 'Attended'] : ['ok', 'Registered']); ?>
        <tr>
          <td><a href="<?= url('event.php?id=' . (int)$r['id']) ?>"><b><?= e($r['title']) ?></b></a><br><small class="muted"><?= e($r['category']) ?></small></td>
          <td><?= fmt_date($r['event_date']) ?><br><small class="muted"><?= fmt_time($r['start_time']) ?></small></td>
          <td><?= e($r['location']) ?></td>
          <td><span class="badge <?= $cls ?>"><?= $label ?></span></td>
          <td>
            <?php if ($r['reg_status'] === 'registered' && !$isPast): ?>
            <form method="post" action="<?= url('student/action.php') ?>" data-confirm="Cancel your registration for this event?">
              <?= csrf_field() ?><input type="hidden" name="do" value="cancel"><input type="hidden" name="event_id" value="<?= (int)$r['id'] ?>">
              <button class="btn btn-danger btn-sm">Cancel</button>
            </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php else: ?>
      <div class="empty"><strong>You have not registered for anything yet</strong>Browse events and reserve your first seat.</div>
    <?php endif; ?>
  </div>
</div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
