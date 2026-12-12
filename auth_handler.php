<?php
ob_start();
include 'db.php';

header('Content-Type: application/json; charset=utf-8');

$response = ['success' => false, 'message' => 'حدث خطأ غير متوقع'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (empty($user) || empty($pass)) {
        $response['message'] = 'يرجى إدخال اسم المستخدم وكلمة المرور';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $userData = $result->fetch_assoc();

            if (password_verify($pass, $userData['password']) || $pass === $userData['password']) {
                $_SESSION['user_id'] = $userData['id'];
                $_SESSION['role'] = $userData['role'];
                $_SESSION['full_name'] = $userData['full_name'];

                $response['success'] = true;
                $response['redirect'] = ($userData['role'] == 'admin' || $userData['role'] == 'manager') ? 'admin.php' : 'pos.php';
            } else {
                $response['message'] = 'كلمة المرور غير صحيحة';
            }
        } else {
            $response['message'] = 'اسم المستخدم غير موجود';
        }
    }
}

ob_end_clean();
echo json_encode($response, JSON_UNESCAPED_UNICODE);
exit();