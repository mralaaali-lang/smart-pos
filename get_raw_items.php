<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json; charset=utf-8');
$result = mysqli_query($conn, "SELECT id, name FROM items WHERE is_raw = 1");
echo json_encode(mysqli_fetch_all($result, MYSQLI_ASSOC), JSON_UNESCAPED_UNICODE);
?>