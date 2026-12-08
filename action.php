<?php
// Handles student POST actions: register / cancel a registration.
require_once __DIR__ . '/../includes/bootstrap.php';
require_student();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('student/dashboard.php');
verify_csrf();

$do = $_POST['do'] ?? '';
$eid = (int)($_POST['event_id'] ?? 0);
$uid = user_id();

try {
    if ($do === 'register') {
        $pdo->beginTransaction();
        // lock the event row so two students cannot take the last seat at once
        $st = $pdo->prepare("SELECT * FROM events WHERE id = ? AND status = 'published' AND event_date >= CURDATE() FOR UPDATE");
        $st->execute([$eid]);
        $ev = $st->fetch();
        if (!$ev) throw new RuntimeException('This event is not open for registration.');

        $n = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ? AND status = 'registered'");
        $n->execute([$eid]);
        if ($ev['capacity'] && (int)$n->fetchColumn() >= (int)$ev['capacity']) throw new RuntimeException('Sorry, this event is full.');

        $ex = $pdo->prepare("SELECT id, status FROM registrations WHERE event_id = ? AND student_id = ?");
        $ex->execute([$eid, $uid]);
        $row = $ex->fetch();
        if ($row && $row['status'] === 'registered') throw new RuntimeException('You are already registered for this event.');

        if ($row) $pdo->prepare("UPDATE registrations SET status='registered', registered_at=NOW() WHERE id = ?")->execute([$row['id']]);
        else      $pdo->prepare("INSERT INTO registrations(event_id, student_id) VALUES(?, ?)")->execute([$eid, $uid]);
        $pdo->commit();
        flash_set('success', 'You are registered. See you there!');
    } elseif ($do === 'cancel') {
        $st = $pdo->prepare("UPDATE registrations SET status='cancelled' WHERE event_id = ? AND student_id = ? AND status='registered'");
        $st->execute([$eid, $uid]);
        flash_set($st->rowCount() ? 'success' : 'warning', $st->rowCount() ? 'Your registration was cancelled.' : 'No active registration to cancel.');
    }
} catch (RuntimeException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash_set('warning', $ex->getMessage());
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash_set('danger', 'Something went wrong. Please try again.');
}
redirect('student/dashboard.php');
