<?php
include 'db.php';
require_once 'auth_guard.php';

header('Content-Type: text/html; charset=utf-8');

function category_reply(int $status, string $message): void
{
    http_response_code($status);
    echo $message;
    exit;
}

$user = session_user();
if ($user === null) {
    category_reply(401, 'انتهت الجلسة، سجّل الدخول من جديد');
}
if (!in_array($user['role'], ['admin', 'manager'], true)) {
    category_reply(403, 'ليس لديك صلاحية لتعديل الأقسام');
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    category_reply(405, 'طريقة الطلب غير مسموحة');
}
require_csrf();

$id   = isset($_POST['id']) && $_POST['id'] !== '' ? intval($_POST['id']) : null;
$name = trim((string)($_POST['name'] ?? ''));

if ($name === '') {
    category_reply(400, 'اسم القسم مطلوب');
}

$imageName = null;

if (isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        category_reply(400, 'تعذّر رفع الصورة');
    }
    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        category_reply(400, 'حجم الصورة يجب أن يكون أقل من 5 ميجابايت');
    }

    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
    $ext = strtolower(pathinfo((string)$_FILES['image']['name'], PATHINFO_EXTENSION));

    $info = @getimagesize($_FILES['image']['tmp_name']);
    if (!$info || !isset($info['mime']) || !in_array($info['mime'], $allowed, true)) {
        category_reply(400, 'الملف ليس صورة مدعومة (jpg, png, webp, gif)');
    }
    if (!isset($allowed[$ext]) || $allowed[$ext] !== $info['mime']) {
        category_reply(400, 'امتداد الصورة لا يطابق محتواها');
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        category_reply(500, 'تعذّر تجهيز مجلد الرفع');
    }

    $imageName = 'cat_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . '/' . $imageName)) {
        category_reply(500, 'تعذّر حفظ الصورة');
    }
}

if ($id) {
    if ($imageName !== null) {
        $stmt = $conn->prepare('UPDATE categories SET name = ?, image = ? WHERE id = ?');
        $stmt->bind_param('ssi', $name, $imageName, $id);
    } else {
        $stmt = $conn->prepare('UPDATE categories SET name = ? WHERE id = ?');
        $stmt->bind_param('si', $name, $id);
    }
    $msg = 'تم تعديل القسم بنجاح ✅';
} else {
    $stmt = $conn->prepare('INSERT INTO categories (name, image) VALUES (?, ?)');
    $stmt->bind_param('ss', $name, $imageName);
    $msg = 'تم إضافة القسم بنجاح ✅';
}

if (!$stmt) {
    category_reply(500, 'خطأ في قاعدة البيانات');
}

if ($stmt->execute()) {
    $stmt->close();
    echo $msg;
} else {
    $stmt->close();
    category_reply(500, 'تعذّر حفظ القسم');
}
