<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json; charset=utf-8');

$data = [];

$sql = "SELECT id,
               COALESCE(date, created_at, NOW()) as created_at,
               COALESCE(total_amount, 0) as total_amount
        FROM purchase_invoices
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

if ($result) {
    while($row = mysqli_fetch_assoc($result)) {
        $row['total_amount'] = floatval($row['total_amount'] ?? 0);
        $data[] = $row;
    }
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
exit();
?>