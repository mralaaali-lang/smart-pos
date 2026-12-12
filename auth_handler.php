<?php
ob_start();
include 'db.php';

header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => 'حدث خطأ غير متوقع'];

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    $response['message'] = 'طريقة الطلب غير مسموحة';
    ob_end_clean();
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit();
}

$username = trim((string)($_POST['username'] ?? ''));
$pass     = (string)($_POST['password'] ?? '');

if ($username === '' || $pass === '') {
    $response['message'] = 'يرجى إدخال اسم المستخدم وكلمة المرور';
    ob_end_clean();
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit();
}

// Throttle brute force: max 10 failed attempts per 15 minutes per session.
$window = 15 * 60;
$now = time();
if (!isset($_SESSION['login_attempts']) || !is_array($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = ['count' => 0, 'since' => $now];
}
if (($now - (int)$_SESSION['login_attempts']['since']) > $window) {
    $_SESSION['login_attempts'] = ['count' => 0, 'since' => $now];
}
if ((int)$_SESSION['login_attempts']['count'] >= 10) {
    $response['message'] = 'محاولات تسجيل دخول كثيرة، حاول بعد 15 دقيقة';
    ob_end_clean();
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit();
}

$userData = null;

$stmt = $conn->prepare('SELECT id, username, password, role, full_name FROM users WHERE username = ? LIMIT 1');
if ($stmt) {
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $userData = $result->fetch_assoc();
    }
    $stmt->close();
}

$storedHash = $userData ? (string)$userData['password'] : '';
$passwordOk = $userData !== null && $storedHash !== '' && password_verify($pass, $storedHash);

if ($passwordOk) {
    $_SESSION['login_attempts'] = ['count' => 0, 'since' => $now];

    // Prevent session fixation.
    session_regenerate_id(true);

    $_SESSION['user_id']   = (int)$userData['id'];
    $_SESSION['role']      = (string)$userData['role'];
    $_SESSION['full_name'] = (string)$userData['full_name'];

    // Upgrade weak/legacy hashes transparently on a successful login.
    if (password_needs_rehash($storedHash, PASSWORD_DEFAULT)) {
        $newHash = password_hash($pass, PASSWORD_DEFAULT);
        $update = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
        if ($update) {
            $uid = (int)$userData['id'];
            $update->bind_param('si', $newHash, $uid);
            $update->execute();
            $update->close();
        }
    }

    $response['success'] = true;
    $response['message'] = 'تم تسجيل الدخول بنجاح';
    $response['redirect'] = in_array($userData['role'], ['admin', 'manager'], true) ? 'admin.php' : 'pos.php';
} else {
    $_SESSION['login_attempts']['count']++;
    usleep(300000);

    // Same message for unknown user and wrong password (no user enumeration).
    $response['message'] = 'اسم المستخدم أو كلمة المرور غير صحيحة';
}

ob_end_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit();
