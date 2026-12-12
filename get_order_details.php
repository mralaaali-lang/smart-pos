<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json; charset=utf-8');

$order_id = intval($_GET['id'] ?? $_GET['order_id'] ?? 0);

if ($order_id > 0) {
    $sql = "SELECT oi.item_id, oi.quantity, oi.price, i.name
            FROM order_items oi
            JOIN items i ON oi.item_id = i.id
            WHERE oi.order_id = $order_id";

    $result = mysqli_query($conn, $sql);
    $details = [];
    while($row = mysqli_fetch_assoc($result)) {
        $details[] = $row;
    }
    echo json_encode($details, JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([]);
}
?>