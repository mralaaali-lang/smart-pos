<?php
include 'db.php';
header('Content-Type: application/json');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data || !isset($data['cart']) || empty($data['cart'])) {
    echo json_encode(['success' => false, 'message' => 'بيانات الفاتورة غير مكتملة']);
    exit;
}

$cart = $data['cart'];
$total = floatval($data['total'] ?? 0);
$subtotal = floatval($data['subtotal'] ?? $total);
$tax = floatval($data['tax'] ?? 0);
$payment_method = mysqli_real_escape_string($conn, $data['payment_method'] ?? 'cash');

$sql_order = "INSERT INTO orders (branch_id, total, subtotal, tax_amount, payment_method, created_at) VALUES (1, '$total', '$subtotal', '$tax', '$payment_method', NOW())";

if (mysqli_query($conn, $sql_order)) {
    $order_id = mysqli_insert_id($conn);

    foreach($cart as $item) {
        $item_id = intval($item['id']);
        $qty = intval($item['qty']);
        $price = floatval($item['price']);

        mysqli_query($conn, "INSERT INTO order_items (order_id, item_id, quantity, price) VALUES ('$order_id', '$item_id', '$qty', '$price')");
        mysqli_query($conn, "UPDATE items SET stock_quantity = GREATEST(stock_quantity - $qty, 0) WHERE id = '$item_id'");
    }
    echo json_encode(['success' => true, 'order_id' => $order_id]);
} else {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
}
?>