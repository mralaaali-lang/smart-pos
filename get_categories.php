<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT * FROM categories ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$data = [];

if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>