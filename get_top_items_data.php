<?php
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');

include 'db.php';
require_once 'auth_guard.php';
require_login();

if (!$conn) {
    die(json_encode(["error" => "Connection failed"]));
}

$limit = max(1, intval($_GET['limit'] ?? 10));

$sql = "SELECT i.name as item_name, COALESCE(SUM(oi.quantity),0) as total_qty, COALESCE(SUM(oi.quantity * oi.price),0) as total_revenue
        FROM order_items oi
        JOIN items i ON oi.item_id = i.id
        GROUP BY oi.item_id
        ORDER BY total_qty DESC
        LIMIT $limit";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die(json_encode(["error" => mysqli_error($conn)]));
}

$data = [];
while($row = mysqli_fetch_assoc($result)) {
    $row['total_qty'] = intval($row['total_qty']);
    $row['total_revenue'] = floatval($row['total_revenue']);
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>