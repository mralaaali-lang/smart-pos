<?php
/**
 * @deprecated هذا الملف غير مستخدم. الوظيفة الحالية تستخدم save_purchase_handler.php
 * تم الاحتفاظ به للتوثيق فقط.
 */
include 'db.php';
require_once 'auth_guard.php';
require_role(['admin', 'manager']);
require_csrf();
$data = json_decode(file_get_contents('php://input'), true);

if($data){
    $id = intval($data['item_id'] ?? 0);
    $qty = floatval($data['qty'] ?? 0);
    $cost = floatval($data['cost'] ?? 0);
    $sup = intval($data['supplier'] ?? 0);

    $sql1 = "INSERT INTO purchases (item_id, supplier_id, quantity, cost_price) VALUES ($id, $sup, $qty, $cost)";
    $sql2 = "UPDATE items SET stock_quantity = stock_quantity + $qty WHERE id = $id";

    if(mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)){
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    }
}
?>