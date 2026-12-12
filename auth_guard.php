<?php
/**
 * Central authorization guards for AJAX/JSON endpoints.
 *
 * Include AFTER db.php so the database connection is available when needed:
 *     include 'db.php';
 *     require_once 'auth_guard.php';
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Sends a JSON error response and stops execution. */
function json_fail(int $status, string $message): void
{
    http_response_code($status);
    if (!headers_sent()) {
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode(['success' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

/** Returns the logged-in user from the session, or null. */
function session_user(): ?array
{
    if (!isset($_SESSION['user_id']) || (int)$_SESSION['user_id'] <= 0) {
        return null;
    }
    return [
        'id'   => (int)$_SESSION['user_id'],
        'role' => (string)($_SESSION['role'] ?? 'cashier'),
    ];
}

/** Requires a logged-in session; returns the session user. */
function require_login(): array
{
    $user = session_user();
    if ($user === null) {
        json_fail(401, 'انتهت الجلسة، سجّل الدخول من جديد');
    }
    return $user;
}

/** Requires one of the given roles (admin / manager / cashier). */
function require_role(array $roles): array
{
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        json_fail(403, 'ليس لديك صلاحية لتنفيذ هذا الإجراء');
    }
    return $user;
}

/**
 * Requires one of the given roles using the database as the source of truth,
 * so a stale session role can never be used to escalate privileges.
 */
function require_role_fresh(mysqli $conn, array $roles): array
{
    $user = require_login();

    $stmt = $conn->prepare('SELECT role FROM users WHERE id = ? LIMIT 1');
    if (!$stmt) {
        json_fail(500, 'خطأ في قاعدة البيانات');
    }
    $stmt->bind_param('i', $user['id']);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        json_fail(401, 'الحساب غير موجود، سجّل الدخول من جديد');
    }

    $role = (string)$row['role'];
    $_SESSION['role'] = $role;

    if (!in_array($role, $roles, true)) {
        json_fail(403, 'ليس لديك صلاحية لتنفيذ هذا الإجراء');
    }

    $user['role'] = $role;
    return $user;
}

/** Rejects anything that is not a POST request. */
function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        json_fail(405, 'طريقة الطلب غير مسموحة');
    }
}

/** Page guard: redirects anonymous visitors to the login screen. */
function require_login_page(): array
{
    $user = session_user();
    if ($user === null) {
        header('Location: index.php');
        exit;
    }
    return $user;
}

/** Page guard for a set of roles; redirects when not allowed. */
function require_role_page(array $roles): array
{
    $user = require_login_page();
    if (!in_array($user['role'], $roles, true)) {
        header('Location: index.php');
        exit;
    }
    return $user;
}

/** Returns (and lazily creates) the CSRF token for this session. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/** Rejects state-changing requests that do not carry the session CSRF token. */
function require_csrf(): void
{
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    $known = $_SESSION['csrf_token'] ?? '';

    if (!is_string($sent) || $sent === '' || !is_string($known) || $known === '' || !hash_equals($known, $sent)) {
        json_fail(403, 'انتهت صلاحية الجلسة أو النموذج، أعد تحميل الصفحة وحاول مرة أخرى');
    }
}
