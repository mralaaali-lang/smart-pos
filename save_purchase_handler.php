<?php
include 'db.php';
require_once 'auth_guard.php';
require_role(['admin', 'manager']);
require_csrf();
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'بيانات غير صالحة']);
    exit;
}

$sup_id = intval($data['supplier_id']);
$store_id = intval($data['store_id']);
$items = $data['items'] ?? [];

if (!$sup_id || !$store_id || empty($items)) {
    echo json_encode(['success' => false, 'message' => 'بيانات ناقصة']);
    exit;
}

$total_amount = 0;
foreach ($items as $item) {
    $total_amount += floatval($item['quantity']) * floatval($item['cost']);
}

$sql_inv = "INSERT INTO purchase_invoices (supplier_id, store_id, total_amount, date) VALUES ('$sup_id', '$store_id', '$total_amount', NOW())";
mysqli_query($conn, $sql_inv);
$inv_id = mysqli_insert_id($conn);

if (!$inv_id) {
    echo json_encode(['success' => false, 'message' => 'فشل في إنشاء الفاتورة']);
    exit;
}

foreach ($items as $item) {
    $id = intval($item['item_id']);
    $qty = floatval($item['quantity']);
    $cost = floatval($item['cost']);

    mysqli_query($conn, "INSERT INTO purchase_details (invoice_id, item_id, quantity, cost) VALUES ('$inv_id', '$id', '$qty', '$cost')");
    mysqli_query($conn, "UPDATE items SET stock_quantity = stock_quantity + $qty WHERE id = $id");
}

echo json_encode(['success' => true, 'invoice_id' => $inv_id]);
?>