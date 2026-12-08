<?php
/**
 * Loaded by every page: session, database connection and helper functions.
 */
require_once __DIR__ . '/../config/config.php';

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
if (session_status() === PHP_SESSION_NONE) session_start();

// ---------- Database (PDO + prepared statements) ----------
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $ex) {
    http_response_code(500);
    exit('Database connection failed. Import database/event_management.sql in phpMyAdmin and check config/config.php.');
}

// ---------- Paths ----------
$__root = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$__doc  = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT']));
define('BASE_URL', rtrim(substr($__root, strlen($__doc)), '/'));

function url(string $path = ''): string { return BASE_URL . '/' . ltrim($path, '/'); }
function redirect(string $path): never  { header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path))); exit; }
function e($v): string                  { return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8'); }

// ---------- Flash messages ----------
function flash_set(string $type, string $msg): void { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function flash_show(): void {
    if (empty($_SESSION['flash'])) return;
    $f = $_SESSION['flash']; unset($_SESSION['flash']);
    echo '<div class="alert alert-' . e($f['type']) . '" role="status">' . e($f['msg']) . '</div>';
}

// ---------- CSRF ----------
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf_token'] ?? '')) {
        http_response_code(419);
        exit('Your session expired. Go back, refresh the page and try again.');
    }
}

// ---------- Authentication / roles ----------
function user(): ?array        { return $_SESSION['user'] ?? null; }
function is_admin(): bool      { return (user()['role'] ?? '') === 'admin'; }
function is_student(): bool    { return (user()['role'] ?? '') === 'student'; }
function user_id(): int        { return (int)(user()['id'] ?? 0); }

function login_user(array $u): void {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']];
}
function require_student(): void {
    if (!is_student()) { flash_set('warning', 'Please log in with your student account to continue.'); redirect('login.php'); }
}
function require_admin(): void {
    if (!is_admin()) { flash_set('warning', 'Administrator sign-in required.'); redirect('admin/login.php'); }
}

// ---------- Formatting ----------
function fmt_date($d): string { return date('D, M j, Y', strtotime($d)); }
function fmt_time($t): string { return date('g:i A', strtotime($t)); }
function initials(string $name): string {
    $p = preg_split('/\s+/', trim($name)); $i = strtoupper(substr($p[0], 0, 1));
    return count($p) > 1 ? $i . strtoupper(substr(end($p), 0, 1)) : $i;
}

// ---------- Event queries ----------
const EVENT_SELECT = "SELECT e.*, c.name AS category,
    (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id AND r.status = 'registered') AS taken
    FROM events e JOIN categories c ON c.id = e.category_id";

function categories(PDO $pdo): array { return $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll(); }
function seats_left(array $ev): ?int { return $ev['capacity'] ? max(0, (int)$ev['capacity'] - (int)$ev['taken']) : null; }
function is_full(array $ev): bool    { return $ev['capacity'] && (int)$ev['taken'] >= (int)$ev['capacity']; }

// ---------- Simple login throttling (5 failures => 60 second lock) ----------
function throttle_wait(string $key): int {
    $t = $_SESSION['throttle'][$key] ?? ['n' => 0, 'until' => 0];
    return max(0, $t['until'] - time());
}
function throttle_fail(string $key): void {
    $t = $_SESSION['throttle'][$key] ?? ['n' => 0, 'until' => 0];
    $t['n']++;
    if ($t['n'] >= 5) { $t = ['n' => 0, 'until' => time() + 60]; }
    $_SESSION['throttle'][$key] = $t;
}
function throttle_clear(string $key): void { unset($_SESSION['throttle'][$key]); }

/** Accept only safe in-site relative redirect targets. */
function safe_next(?string $n): string {
    $n = (string)$n;
    return ($n !== '' && !preg_match('#^(/|\\\\|[a-z]+:)#i', $n) && !str_contains($n, '..')) ? $n : '';
}
