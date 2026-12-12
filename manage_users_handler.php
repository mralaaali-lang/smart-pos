<?php
include 'db.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

if ($action == 'fetch') {
    $result = mysqli_query($conn, "SELECT id, username, full_name, role FROM users ORDER BY id DESC");
    echo json_encode(mysqli_fetch_all($result, MYSQLI_ASSOC), JSON_UNESCAPED_UNICODE);
} elseif ($action == 'save') {
    $id = intval($_POST['id'] ?? 0);
    $name = mysqli_real_escape_string($conn, $_POST['full_name'] ?? '');
    $user = mysqli_real_escape_string($conn, $_POST['username'] ?? '');
    $role = mysqli_real_escape_string($conn, $_POST['role'] ?? 'cashier');
    $pass = $_POST['password'] ?? '';

    if (empty($user)) {
        echo json_encode(['success' => false, 'message' => 'اسم المستخدم مطلوب']);
        exit;
    }

    if ($id > 0) {
        $query = "UPDATE users SET full_name='$name', username='$user', role='$role'";
        if (!empty($pass)) {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $query .= ", password='$hashed'";
        }
        $query .= " WHERE id='$id'";
    } else {
        if (empty($pass)) {
            echo json_encode(['success' => false, 'message' => 'كلمة المرور مطلوبة للمستخدم الجديد']);
            exit;
        }
        $hashed = password_hash($pass, PASSWORD_DEFAULT);
        $query = "INSERT INTO users (full_name, username, password, role) VALUES ('$name', '$user', '$hashed', '$role')";
    }

    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    }
}
?>