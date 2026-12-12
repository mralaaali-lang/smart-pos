<?php
include 'db.php';
require_once 'auth_guard.php';

header('Content-Type: application/json; charset=utf-8');

// Store settings are admin-only; role is verified against the database.
require_role_fresh($conn, ['admin']);
require_post();
require_csrf();

$res_name    = trim((string)($_POST['res_name'] ?? ''));
$store_code  = trim((string)($_POST['store_code'] ?? ''));
$email       = trim((string)($_POST['email'] ?? ''));
$phone       = trim((string)($_POST['phone'] ?? ''));
$address     = trim((string)($_POST['address'] ?? ''));
$city        = trim((string)($_POST['city'] ?? ''));
$header_note = trim((string)($_POST['header_note'] ?? ''));
$footer_note = trim((string)($_POST['footer_note'] ?? ''));

$logoName = null;

if (isset($_FILES['logo']) && ($_FILES['logo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
        json_fail(400, 'تعذّر رفع الشعار');
    }
    if ($_FILES['logo']['size'] > 5 * 1024 * 1024) {
        json_fail(400, 'حجم الشعار يجب أن يكون أقل من 5 ميجابايت');
    }

    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif', 'svg' => 'image/svg+xml'];
    $ext = strtolower(pathinfo((string)$_FILES['logo']['name'], PATHINFO_EXTENSION));

    if ($ext === 'svg') {
        // SVG is served as a static asset only; refuse files that embed scripts.
        $svg = (string)file_get_contents($_FILES['logo']['tmp_name']);
        if (preg_match('/<\s*script|on\w+\s*=|javascript:/i', $svg)) {
            json_fail(400, 'ملف SVG يحتوي على كود غير مسموح');
        }
    } else {
        $info = @getimagesize($_FILES['logo']['tmp_name']);
        if (!$info || !isset($info['mime']) || !in_array($info['mime'], $allowed, true)) {
            json_fail(400, 'الشعار ليس صورة مدعومة (jpg, png, webp, gif, svg)');
        }
        if (!isset($allowed[$ext]) || $allowed[$ext] !== $info['mime']) {
            json_fail(400, 'امتداد الشعار لا يطابق محتواه');
        }
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        json_fail(500, 'تعذّر تجهيز مجلد الرفع');
    }

    $logoName = 'logo_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . '/' . $logoName)) {
        json_fail(500, 'تعذّر حفظ الشعار');
    }
}

$exists = mysqli_query($conn, 'SELECT id FROM restaurant_settings WHERE id = 1');
if (!$exists) {
    json_fail(500, 'خطأ في قاعدة البيانات');
}

if (mysqli_num_rows($exists) === 0) {
    $stmt = $conn->prepare('INSERT INTO restaurant_settings (id, res_name, store_code, email, phone, address, city, header_note, footer_note, logo)
                            VALUES (1, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    if (!$stmt) {
        json_fail(500, 'خطأ في قاعدة البيانات');
    }
    $stmt->bind_param('sssssssss', $res_name, $store_code, $email, $phone, $address, $city, $header_note, $footer_note, $logoName);
} else {
    $stmt = $conn->prepare('UPDATE restaurant_settings SET res_name = ?, store_code = ?, email = ?, phone = ?, address = ?, city = ?, header_note = ?, footer_note = ? WHERE id = 1');
    if (!$stmt) {
        json_fail(500, 'خطأ في قاعدة البيانات');
    }
    $stmt->bind_param('ssssssss', $res_name, $store_code, $email, $phone, $address, $city, $header_note, $footer_note);
}

if (!$stmt->execute()) {
    $stmt->close();
    json_fail(500, 'تعذّر حفظ الإعدادات');
}
$stmt->close();

if ($logoName !== null) {
    $logoStmt = $conn->prepare('UPDATE restaurant_settings SET logo = ? WHERE id = 1');
    if ($logoStmt) {
        $logoStmt->bind_param('s', $logoName);
        $logoStmt->execute();
        $logoStmt->close();
    }
}

echo json_encode(['success' => true, 'message' => 'تم تحديث إعدادات المخزن بنجاح ✅'], JSON_UNESCAPED_UNICODE);
