<?php
include 'db.php';
require_once 'auth_guard.php';

header('Content-Type: text/html; charset=utf-8');

function item_reply(int $status, string $message): void
{
    http_response_code($status);
    echo $message;
    exit;
}

// Only admins and managers may change the catalogue.
$user = session_user();
if ($user === null) {
    item_reply(401, 'انتهت الجلسة، سجّل الدخول من جديد');
}
if (!in_array($user['role'], ['admin', 'manager'], true)) {
    item_reply(403, 'ليس لديك صلاحية لتعديل الأصناف');
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    item_reply(405, 'طريقة الطلب غير مسموحة');
}
require_csrf();

$id       = intval($_POST['item_id'] ?? 0);
$name     = trim((string)($_POST['name'] ?? ''));
$price    = round(floatval($_POST['price'] ?? 0), 2);
$category = intval($_POST['category_id'] ?? 0);
$is_raw   = isset($_POST['is_raw']) && $_POST['is_raw'] !== '0' ? 1 : 0;
$stock    = intval($_POST['stock_quantity'] ?? 0);

if ($name === '') {
    item_reply(400, 'اسم الصنف مطلوب');
}
if ($price < 0) {
    item_reply(400, 'السعر غير صالح');
}

$imageName = null;

if (isset($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        item_reply(400, 'تعذّر رفع الصورة');
    }
    if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
        item_reply(400, 'حجم الصورة يجب أن يكون أقل من 5 ميجابايت');
    }

    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
    $ext = strtolower(pathinfo((string)$_FILES['image']['name'], PATHINFO_EXTENSION));

    $info = @getimagesize($_FILES['image']['tmp_name']);
    if (!$info || !isset($info['mime']) || !in_array($info['mime'], $allowed, true)) {
        item_reply(400, 'الملف ليس صورة مدعومة (jpg, png, webp, gif)');
    }
    if (!isset($allowed[$ext]) || $allowed[$ext] !== $info['mime']) {
        item_reply(400, 'امتداد الصورة لا يطابق محتواها');
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        item_reply(500, 'تعذّر تجهيز مجلد الرفع');
    }

    // Server-generated name: never trust the client file name.
    $imageName = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . '/' . $imageName)) {
        item_reply(500, 'تعذّر حفظ الصورة');
    }
}

if ($id > 0) {
    if ($imageName !== null) {
        $stmt = $conn->prepare('UPDATE items SET name = ?, price = ?, category_id = ?, is_raw = ?, stock_quantity = ?, image = ? WHERE id = ?');
        $stmt->bind_param('sdiiisi', $name, $price, $category, $is_raw, $stock, $imageName, $id);
    } else {
        $stmt = $conn->prepare('UPDATE items SET name = ?, price = ?, category_id = ?, is_raw = ?, stock_quantity = ? WHERE id = ?');
        $stmt->bind_param('sdiiii', $name, $price, $category, $is_raw, $stock, $id);
    }
} else {
    $stmt = $conn->prepare('INSERT INTO items (name, price, category_id, is_raw, stock_quantity, image) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sdiiis', $name, $price, $category, $is_raw, $stock, $imageName);
}

if (!$stmt) {
    item_reply(500, 'خطأ في قاعدة البيانات');
}

if ($stmt->execute()) {
    $stmt->close();
    echo 'تم الحفظ بنجاح ✅';
} else {
    $stmt->close();
    item_reply(500, 'تعذّر حفظ الصنف');
}
