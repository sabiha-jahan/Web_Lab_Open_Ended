<?php
// Download registrations as a CSV file (respects the same filters as the registrations page).
require_once __DIR__ . '/../includes/bootstrap.php';
require_admin();

$sql = "SELECT u.name, u.email, u.student_no, e.title, e.event_date, r.status, r.registered_at
        FROM registrations r JOIN users u ON u.id = r.student_id JOIN events e ON e.id = r.event_id WHERE 1=1"; $args = [];
if (!empty($_GET['event'])) { $sql .= " AND r.event_id = ?"; $args[] = (int)$_GET['event']; }
if (in_array($_GET['status'] ?? '', ['registered', 'cancelled'], true)) { $sql .= " AND r.status = ?"; $args[] = $_GET['status']; }
if (!empty($_GET['q'])) { $sql .= " AND (u.name LIKE ? OR u.email LIKE ? OR u.student_no LIKE ?)"; $l = '%' . $_GET['q'] . '%'; array_push($args, $l, $l, $l); }
$st = $pdo->prepare($sql . " ORDER BY e.event_date, u.name"); $st->execute($args);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="registrations_' . date('Ymd') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows names correctly
fputcsv($out, ['Student', 'Email', 'Student ID', 'Event', 'Event date', 'Status', 'Registered at']);
while ($r = $st->fetch()) {
    // prefix risky cells so spreadsheet apps never run them as formulas
    $row = array_map(fn($v) => preg_match('/^[=+\-@]/', (string)$v) ? "'" . $v : $v, array_values($r));
    fputcsv($out, $row);
}
fclose($out);
