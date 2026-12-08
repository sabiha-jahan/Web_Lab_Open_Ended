<?php
$title = 'Dashboard'; $active = 'dashboard';
require_once __DIR__ . '/../includes/admin_header.php';

$count = fn(string $sql) => (int)$pdo->query($sql)->fetchColumn();
$totalEvents = $count("SELECT COUNT(*) FROM events");
$upcoming    = $count("SELECT COUNT(*) FROM events WHERE status='published' AND event_date >= CURDATE()");
$drafts      = $count("SELECT COUNT(*) FROM events WHERE status='draft'");
$students    = $count("SELECT COUNT(*) FROM users WHERE role='student'");
$activeRegs  = $count("SELECT COUNT(*) FROM registrations WHERE status='registered'");

$top = $pdo->query(EVENT_SELECT . " WHERE e.event_date >= CURDATE() AND e.status='published' ORDER BY taken DESC, e.event_date LIMIT 5")->fetchAll();
$recent = $pdo->query("SELECT r.status, r.registered_at, u.name, e.title FROM registrations r
    JOIN users u ON u.id = r.student_id JOIN events e ON e.id = r.event_id ORDER BY r.registered_at DESC, r.id DESC LIMIT 6")->fetchAll();
?>
<header>
  <div><h1>Dashboard</h1><p class="muted" style="margin:0">Welcome back, <?= e(explode(' ', user()['name'])[0]) ?>.</p></div>
  <a class="btn btn-green" href="<?= url('admin/event_form.php') ?>">New event</a>
</header>
<?php flash_show(); ?>
<div class="stats">
  <div class="stat"><b><?= $totalEvents ?></b><span>Total events</span></div>
  <div class="stat"><b><?= $upcoming ?></b><span>Upcoming published</span></div>
  <div class="stat"><b><?= $drafts ?></b><span>Drafts</span></div>
  <div class="stat"><b><?= $students ?></b><span>Students</span></div>
  <div class="stat"><b><?= $activeRegs ?></b><span>Active registrations</span></div>
</div>
<div class="two">
  <section class="panel">
    <h2>Most popular upcoming events</h2>
    <?php if ($top): ?><div class="bars">
      <?php foreach ($top as $ev): $pct = $ev['capacity'] ? min(100, round($ev['taken'] / $ev['capacity'] * 100)) : 0; ?>
        <div class="bar-row">
          <div class="top"><a href="<?= url('admin/event_form.php?id=' . (int)$ev['id']) ?>"><?= e($ev['title']) ?></a><span><?= (int)$ev['taken'] ?><?= $ev['capacity'] ? ' / ' . (int)$ev['capacity'] : '' ?></span></div>
          <div class="seats <?= $pct >= 100 ? 'full' : ($pct >= 80 ? 'low' : '') ?>"><i style="width:<?= $ev['capacity'] ? $pct : min(100, $ev['taken'] * 10) ?>%"></i></div>
        </div>
      <?php endforeach; ?>
    </div><?php else: ?><div class="empty">No upcoming events.</div><?php endif; ?>
  </section>
  <section class="panel">
    <h2>Latest activity</h2>
    <?php foreach ($recent as $r): ?>
      <p style="margin:0 0 12px"><b><?= e($r['name']) ?></b> <?= $r['status'] === 'registered' ? 'registered for' : 'cancelled' ?> <?= e($r['title']) ?><br><small class="muted"><?= date('M j, g:i A', strtotime($r['registered_at'])) ?></small></p>
    <?php endforeach; if (!$recent) echo '<div class="empty">No activity yet.</div>'; ?>
    <a class="link" href="<?= url('admin/registrations.php') ?>">All registrations</a>
  </section>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
