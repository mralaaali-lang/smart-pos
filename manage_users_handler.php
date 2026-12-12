<?php
include 'db.php';
require_once 'auth_guard.php';

header('Content-Type: application/json; charset=utf-8');

// User management is admin-only, and the role is re-checked against the database.
$admin = require_role_fresh($conn, ['admin']);

$action = $_GET['action'] ?? '';

if ($action === 'fetch') {
    $result = mysqli_query($conn, "SELECT id, username, full_name, role FROM users ORDER BY id DESC");
    if (!$result) {
        json_fail(500, 'تعذّر تحميل المستخدمين');
    }
    echo json_encode(mysqli_fetch_all($result, MYSQLI_ASSOC), JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action !== 'save') {
    json_fail(400, 'إجراء غير معروف');
}

require_post();
require_csrf();

$id       = intval($_POST['id'] ?? 0);
$name     = trim((string)($_POST['full_name'] ?? ''));
$username = trim((string)($_POST['username'] ?? ''));
$role     = (string)($_POST['role'] ?? 'cashier');
$pass     = (string)($_POST['password'] ?? '');

if ($username === '') {
    json_fail(400, 'اسم المستخدم مطلوب');
}
if (!in_array($role, ['admin', 'manager', 'cashier'], true)) {
    json_fail(400, 'الدور المحدد غير صالح');
}

// Nobody may strip their own admin rights (avoids locking the last admin out).
if ($id === $admin['id'] && $role !== 'admin') {
    json_fail(400, 'لا يمكنك تغيير دور حسابك الحالي');
}

// Usernames must stay unique even if the table has no UNIQUE index.
$dupe = $conn->prepare('SELECT id FROM users WHERE username = ? AND id <> ? LIMIT 1');
if ($dupe) {
    $dupe->bind_param('si', $username, $id);
    $dupe->execute();
    $existing = $dupe->get_result()->fetch_assoc();
    $dupe->close();
    if ($existing) {
        json_fail(409, 'اسم المستخدم مستخدم بالفعل');
    }
}

if ($id > 0) {
    if ($pass !== '') {
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET full_name = ?, username = ?, role = ?, password = ? WHERE id = ?');
        $stmt->bind_param('ssssi', $name, $username, $role, $hashed, $id);
    } else {
        $stmt = $conn->prepare('UPDATE users SET full_name = ?, username = ?, role = ? WHERE id = ?');
        $stmt->bind_param('sssi', $name, $username, $role, $id);
    }
} else {
    if ($pass === '') {
        json_fail(400, 'كلمة المرور مطلوبة للمستخدم الجديد');
    }
    $hashed = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('ssss', $name, $username, $hashed, $role);
}

if (!$stmt) {
    json_fail(500, 'خطأ في قاعدة البيانات');
}

if (!$stmt->execute()) {
    $error = $stmt->error;
    $stmt->close();
    if (stripos($error, 'Duplicate') !== false) {
        json_fail(409, 'اسم المستخدم مستخدم بالفعل');
    }
    json_fail(500, 'تعذّر حفظ المستخدم');
}

$stmt->close();
echo json_encode(['success' => true], JSON_UNESCAPED_UNICODE);
