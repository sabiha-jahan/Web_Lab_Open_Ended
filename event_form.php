<?php
$title = 'Event'; $active = 'events';
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$ev = ['title' => '', 'category_id' => '', 'description' => '', 'event_date' => '', 'start_time' => '', 'end_time' => '', 'location' => '', 'capacity' => '', 'status' => 'published'];
if ($id) {
    $st = $pdo->prepare("SELECT * FROM events WHERE id = ?"); $st->execute([$id]);
    $ev = $st->fetch();
    if (!$ev) { flash_set('danger', 'Event not found.'); redirect('admin/events.php'); }
}
$cats = categories($pdo); $errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach (['title', 'description', 'event_date', 'start_time', 'end_time', 'location'] as $k) $ev[$k] = trim($_POST[$k] ?? '');
    $ev['category_id'] = (int)($_POST['category_id'] ?? 0);
    $ev['capacity']    = $_POST['capacity'] === '' ? '' : (int)$_POST['capacity'];
    $ev['status']      = ($_POST['status'] ?? '') === 'draft' ? 'draft' : 'published';

    if (mb_strlen($ev['title']) < 4)  $errors[] = 'Title must be at least 4 characters.';
    if (!$ev['category_id'])          $errors[] = 'Choose a category.';
    if (mb_strlen($ev['description']) < 20) $errors[] = 'Description must be at least 20 characters.';
    if (!$ev['event_date'] || !$ev['start_time'] || $ev['location'] === '') $errors[] = 'Date, start time and venue are required.';
    if ($ev['event_date'] && !$id && $ev['event_date'] < date('Y-m-d')) $errors[] = 'Choose today or a future date.';
    if ($ev['end_time'] && $ev['end_time'] <= $ev['start_time']) $errors[] = 'End time must be after the start time.';
    if ($ev['capacity'] !== '' && $ev['capacity'] < 1) $errors[] = 'Capacity must be 1 or more (leave empty for unlimited).';
    if (!$errors && $id && $ev['capacity'] !== '') {
        $n = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status='registered'"); $n->execute([$id]);
        if ($ev['capacity'] < (int)$n->fetchColumn()) $errors[] = 'Capacity cannot be lower than the number of current registrations.';
    }
    if (!$errors) {
        $vals = [$ev['title'], $ev['category_id'], $ev['description'], $ev['event_date'], $ev['start_time'], $ev['end_time'] ?: null, $ev['location'], $ev['capacity'] === '' ? null : $ev['capacity'], $ev['status']];
        if ($id) $pdo->prepare("UPDATE events SET title=?,category_id=?,description=?,event_date=?,start_time=?,end_time=?,location=?,capacity=?,status=? WHERE id=?")->execute([...$vals, $id]);
        else     $pdo->prepare("INSERT INTO events(title,category_id,description,event_date,start_time,end_time,location,capacity,status,created_by) VALUES(?,?,?,?,?,?,?,?,?,?)")->execute([...$vals, user_id()]);
        flash_set('success', $id ? 'Event updated.' : 'Event created.');
        redirect('admin/events.php');
    }
}
$title = $id ? 'Edit event' : 'New event';
include __DIR__ . '/../includes/admin_header.php';
?>
<header><h1><?= e($title) ?></h1><a class="btn btn-ghost" href="<?= url('admin/events.php') ?>">Back to events</a></header>
<div class="panel form-panel">
  <?php foreach ($errors as $er) echo '<div class="alert alert-danger">' . e($er) . '</div>'; ?>
  <form method="post">
    <?= csrf_field() ?>
    <div class="row2">
      <div class="field"><label for="t">Event title</label><input class="input" id="t" name="title" required value="<?= e($ev['title']) ?>"></div>
      <div class="field"><label for="c">Category</label><select id="c" name="category_id" required><option value="">Choose...</option>
        <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)$ev['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="field"><label for="d">Description</label><textarea id="d" name="description" required><?= e($ev['description']) ?></textarea></div>
    <div class="row2">
      <div class="field"><label for="dt">Date</label><input class="input" id="dt" type="date" name="event_date" required value="<?= e($ev['event_date']) ?>"></div>
      <div class="field"><label for="l">Venue</label><input class="input" id="l" name="location" required value="<?= e($ev['location']) ?>"></div>
    </div>
    <div class="row2">
      <div class="field"><label for="s">Start time</label><input class="input" id="s" type="time" name="start_time" required value="<?= e(substr($ev['start_time'], 0, 5)) ?>"></div>
      <div class="field"><label for="en">End time (optional)</label><input class="input" id="en" type="time" name="end_time" value="<?= e(substr((string)$ev['end_time'], 0, 5)) ?>"></div>
    </div>
    <div class="row2">
      <div class="field"><label for="cp">Seat limit</label><input class="input" id="cp" type="number" min="1" name="capacity" value="<?= e($ev['capacity']) ?>"><p class="hint">Leave empty for unlimited seats.</p></div>
      <div class="field"><label for="st">Visibility</label><select id="st" name="status"><option value="published" <?= $ev['status'] === 'published' ? 'selected' : '' ?>>Published (visible to students)</option><option value="draft" <?= $ev['status'] === 'draft' ? 'selected' : '' ?>>Draft (hidden)</option></select></div>
    </div>
    <button class="btn btn-green"><?= $id ? 'Save changes' : 'Create event' ?></button>
  </form>
</div>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
