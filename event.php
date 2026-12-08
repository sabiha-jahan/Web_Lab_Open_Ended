<?php
require_once 'includes/bootstrap.php';
require_once 'includes/event_card.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare(EVENT_SELECT . " WHERE e.id = ? AND e.status = 'published'");
$st->execute([$id]);
$ev = $st->fetch();

if (!$ev) {
    http_response_code(404); $title = 'Event not found'; include 'includes/header.php';
    echo '<section class="content container"><div class="panel empty"><strong>Event not found</strong>It may have been removed or is not published yet.<br><br><a class="btn btn-green" href="' . url('events.php') . '">Browse events</a></div></section>';
    include 'includes/footer.php'; exit;
}

$past = $ev['event_date'] < date('Y-m-d');
$mine = null;
if (is_student()) {
    $r = $pdo->prepare("SELECT status FROM registrations WHERE event_id = ? AND student_id = ?");
    $r->execute([$id, user_id()]); $mine = $r->fetchColumn() ?: null;
}
$title = $ev['title'];
include 'includes/header.php';
?>
<section class="page-head"><div class="container">
  <p><a href="<?= url('events.php') ?>">&larr; All events</a></p>
  <h1><?= e($ev['title']) ?></h1><p><?= e($ev['category']) ?></p>
</div></section>
<section class="content"><div class="container">
  <div class="event-detail-image">
    <img src="<?= url(event_image_file($ev)) ?>" alt="<?= e($ev['category'] . ' event: ' . $ev['title']) ?>">
    <span><?= e($ev['category']) ?></span>
  </div>
  <div class="detail">
  <div class="panel"><?php flash_show(); ?><h2>About this event</h2><p style="white-space:pre-line;max-width:70ch"><?= e($ev['description']) ?></p></div>
  <aside class="panel side">
    <ul class="facts">
      <li><b>Date</b><span><?= fmt_date($ev['event_date']) ?></span></li>
      <li><b>Time</b><span><?= fmt_time($ev['start_time']) ?><?= $ev['end_time'] ? ' to ' . fmt_time($ev['end_time']) : '' ?></span></li>
      <li><b>Venue</b><span><?= e($ev['location']) ?></span></li>
    </ul>
    <?= seats_bar($ev) ?>
    <div style="margin-top:18px">
    <?php if ($past): ?>
      <span class="badge">This event has ended</span>
    <?php elseif (is_student()): ?>
      <?php if ($mine === 'registered'): ?>
        <div class="alert alert-success">You are registered.</div>
        <form method="post" action="<?= url('student/action.php') ?>" data-confirm="Cancel your registration for this event?">
          <?= csrf_field() ?><input type="hidden" name="do" value="cancel"><input type="hidden" name="event_id" value="<?= $id ?>">
          <button class="btn btn-danger btn-block">Cancel registration</button>
        </form>
      <?php else: ?>
        <form method="post" action="<?= url('student/action.php') ?>">
          <?= csrf_field() ?><input type="hidden" name="do" value="register"><input type="hidden" name="event_id" value="<?= $id ?>">
          <button class="btn btn-green btn-block" <?= is_full($ev) ? 'disabled' : '' ?>><?= is_full($ev) ? 'Event is full' : ($mine === 'cancelled' ? 'Register again' : 'Register for this event') ?></button>
        </form>
      <?php endif; ?>
    <?php elseif (is_admin()): ?>
      <p class="hint">You are signed in as an administrator. Only student accounts can register.</p>
    <?php else: ?>
      <a class="btn btn-green btn-block" href="<?= url('login.php?next=' . urlencode('event.php?id=' . $id)) ?>">Log in to register</a>
      <p class="hint" style="text-align:center;margin-top:10px">No account? <a class="link" href="<?= url('register.php') ?>">Create one</a></p>
    <?php endif; ?>
    </div>
  </aside>
</div>
</div></section>
<?php include 'includes/footer.php'; ?>
