<?php
include 'db.php';
require_once 'auth_guard.php';
require_role(['admin', 'manager']);
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

if ($action == 'fetch') {
    $result = mysqli_query($conn, "SELECT * FROM suppliers ORDER BY id DESC");
    echo json_encode(mysqli_fetch_all($result, MYSQLI_ASSOC), JSON_UNESCAPED_UNICODE);
} elseif ($action == 'save') {
    require_post();
    require_csrf();

    $id = intval($_POST['id'] ?? 0);
    $name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
    $address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');

    if ($id > 0) {
        $query = "UPDATE suppliers SET name='$name', phone='$phone', address='$address' WHERE id='$id'";
    } else {
        $query = "INSERT INTO suppliers (name, phone, address) VALUES ('$name', '$phone', '$address')";
    }

    if (mysqli_query($conn, $query)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    }
}
?>