<?php
include 'db.php';
header('Content-Type: application/json; charset=utf-8');

$user = $_POST['username'] ?? '';
$pass = $_POST['password'] ?? '';
$role = $_POST['role'] ?? '';

$stmt = $conn->prepare("SELECT password FROM users WHERE username = ? AND role = ?");
$stmt->bind_param("ss", $user, $role);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if (password_verify($pass, $row['password']) || $pass == $row['password']) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false]);
    }
} else {
    echo json_encode(['success' => false]);
}
?>