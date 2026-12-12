<?php
include 'db.php';
require_once 'auth_guard.php';

header('Content-Type: application/json; charset=utf-8');

// Any logged-in user (cashier included) may create an order.
require_login();
require_post();
require_csrf();

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data) || empty($data['cart']) || !is_array($data['cart'])) {
    json_fail(400, 'بيانات الفاتورة غير مكتملة');
}
if (count($data['cart']) > 200) {
    json_fail(400, 'عدد الأصناف في الفاتورة كبير جدًا');
}

$paymentMethod = (string)($data['payment_method'] ?? 'cash');
if (!in_array($paymentMethod, ['cash', 'visa'], true)) {
    $paymentMethod = 'cash';
}

// Merge duplicate lines and validate quantities server-side.
$quantities = [];
foreach ($data['cart'] as $line) {
    $itemId = intval($line['id'] ?? 0);
    $qty    = intval($line['qty'] ?? 0);
    if ($itemId <= 0 || $qty <= 0) {
        json_fail(400, 'بيانات أحد الأصناف غير صحيحة');
    }
    $quantities[$itemId] = ($quantities[$itemId] ?? 0) + $qty;
}

// Prices always come from the database, never from the browser.
$priceStmt = $conn->prepare('SELECT id, name, price FROM items WHERE id = ? LIMIT 1');
if (!$priceStmt) {
    json_fail(500, 'خطأ في قاعدة البيانات');
}

$lines = [];
$subtotal = 0.0;

foreach ($quantities as $itemId => $qty) {
    $priceStmt->bind_param('i', $itemId);
    $priceStmt->execute();
    $item = $priceStmt->get_result()->fetch_assoc();

    if (!$item) {
        $priceStmt->close();
        json_fail(400, 'أحد الأصناف غير موجود');
    }

    $price = round((float)$item['price'], 2);
    $lineTotal = round($price * $qty, 2);
    $subtotal += $lineTotal;

    $lines[] = ['id' => (int)$item['id'], 'qty' => $qty, 'price' => $price];
}
$priceStmt->close();

$subtotal = round($subtotal, 2);
// The cashier may choose not to apply tax; the rate itself is computed here.
$tax = round(floatval($data['tax'] ?? 0), 2) > 0 ? round($subtotal * 0.14, 2) : 0.00;
$total = round($subtotal + $tax, 2);

$conn->begin_transaction();

try {
    $orderStmt = $conn->prepare('INSERT INTO orders (branch_id, total, subtotal, tax_amount, payment_method, created_at) VALUES (1, ?, ?, ?, ?, NOW())');
    if (!$orderStmt) {
        throw new RuntimeException('prepare order failed');
    }
    $orderStmt->bind_param('ddds', $total, $subtotal, $tax, $paymentMethod);
    if (!$orderStmt->execute()) {
        throw new RuntimeException('insert order failed');
    }
    $orderId = (int)$conn->insert_id;
    $orderStmt->close();

    $lineStmt = $conn->prepare('INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)');
    $stockStmt = $conn->prepare('UPDATE items SET stock_quantity = GREATEST(stock_quantity - ?, 0) WHERE id = ?');
    if (!$lineStmt || !$stockStmt) {
        throw new RuntimeException('prepare lines failed');
    }

    foreach ($lines as $line) {
        $lineStmt->bind_param('iiid', $orderId, $line['id'], $line['qty'], $line['price']);
        if (!$lineStmt->execute()) {
            throw new RuntimeException('insert line failed');
        }
        $stockStmt->bind_param('ii', $line['qty'], $line['id']);
        if (!$stockStmt->execute()) {
            throw new RuntimeException('stock update failed');
        }
    }

    $lineStmt->close();
    $stockStmt->close();
    $conn->commit();

    echo json_encode(['success' => true, 'order_id' => $orderId], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $conn->rollback();
    json_fail(500, 'تعذّر حفظ الطلب');
}
