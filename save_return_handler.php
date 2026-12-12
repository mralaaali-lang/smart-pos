<?php
include 'db.php';
require_once 'auth_guard.php';
require_role(['admin', 'manager']);
require_csrf();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['order_id']) || !isset($data['items'])) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صالحة']);
    exit;
}

$order_id = intval($data['order_id']);
$items = $data['items'];

foreach ($items as $item) {
    $id = intval($item['item_id']);
    $qty = floatval($item['quantity']);

    mysqli_query($conn, "INSERT INTO sales_returns (order_id, item_id, quantity, date) VALUES ('$order_id', '$id', '$qty', NOW())");
    mysqli_query($conn, "UPDATE items SET stock_quantity = stock_quantity + $qty WHERE id = $id");
}

echo json_encode(['success' => true]);
?>