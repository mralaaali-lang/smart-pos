<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT s.name as supplier_name,
        COUNT(pi.id) as bill_count,
        COALESCE(SUM(pd.quantity * pd.cost),0) as total_spent,
        MAX(COALESCE(pi.date, pi.date)) as last_date
        FROM suppliers s
        LEFT JOIN purchase_invoices pi ON s.id = pi.supplier_id
        LEFT JOIN purchase_details pd ON pi.id = pd.invoice_id
        GROUP BY s.id
        ORDER BY total_spent DESC";

$result = mysqli_query($conn, $sql);
$data = [];
while($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}
echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>