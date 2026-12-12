<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json');

// جلب الفواتير مع التأكد من وجود البيانات
$sql = "SELECT id, total, created_at, payment_method as method, tax_amount as tax FROM orders ORDER BY id DESC LIMIT 50";
$result = mysqli_query($conn, $sql);

$orders = [];
if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
}
echo json_encode($orders, JSON_UNESCAPED_UNICODE);
?>