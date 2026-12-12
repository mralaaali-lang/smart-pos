<?php
include 'db.php';
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'غير مصرح لك']);
    exit;
}

$type = mysqli_real_escape_string($conn, $_GET['type'] ?? '');
$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'معرف غير صالح']);
    exit;
}

if ($type == 'order') {
    $items = mysqli_query($conn, "SELECT item_id, quantity FROM order_items WHERE order_id = $id");
    while($row = mysqli_fetch_assoc($items)) {
        $item_id = intval($row['item_id']);
        $qty = floatval($row['quantity']);
        mysqli_query($conn, "UPDATE items SET stock_quantity = stock_quantity + $qty WHERE id = $item_id");
    }
    mysqli_query($conn, "DELETE FROM order_items WHERE order_id = $id");
    mysqli_query($conn, "DELETE FROM orders WHERE id = $id");
    echo json_encode(['success' => true]);
} elseif ($type == 'item') {
    $check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM order_items WHERE item_id = $id");
    $cnt = mysqli_fetch_assoc($check)['cnt'];
    if ($cnt > 0) {
        echo json_encode(['success' => false, 'message' => 'لا يمكن حذف الصنف، يوجد طلبات مرتبطة به']);
        exit;
    }
    mysqli_query($conn, "DELETE FROM items WHERE id = $id");
    echo json_encode(['success' => true]);
} elseif ($type == 'category') {
    $check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM items WHERE category_id = $id");
    $cnt = mysqli_fetch_assoc($check)['cnt'];
    if ($cnt > 0) {
        echo json_encode(['success' => false, 'message' => 'لا يمكن حذف القسم، يوجد أصناف مرتبطة به']);
        exit;
    }
    mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
    echo json_encode(['success' => true]);
} elseif ($type == 'supplier') {
    $check = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM purchase_invoices WHERE supplier_id = $id");
    $cnt = mysqli_fetch_assoc($check)['cnt'];
    if ($cnt > 0) {
        echo json_encode(['success' => false, 'message' => 'لا يمكن حذف المورد، يوجد فواتير مشتريات مرتبطة به']);
        exit;
    }
    mysqli_query($conn, "DELETE FROM suppliers WHERE id = $id");
    echo json_encode(['success' => true]);
} elseif ($type == 'user') {
    if ($id == $_SESSION['user_id']) {
        echo json_encode(['success' => false, 'message' => 'لا يمكن حذف المستخدم الحالي']);
        exit;
    }
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'نوع غير معروف']);
}
?>