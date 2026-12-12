<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json; charset=utf-8');

$inv_id = intval($_GET['inv_id'] ?? 0);

if ($inv_id > 0) {
    $sql = "SELECT pd.item_id, pd.quantity, pd.cost, i.name as item_name
            FROM purchase_details pd
            JOIN items i ON pd.item_id = i.id
            WHERE pd.invoice_id = $inv_id";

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