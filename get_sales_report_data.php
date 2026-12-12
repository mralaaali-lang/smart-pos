<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json; charset=utf-8');

$from = mysqli_real_escape_string($conn, $_GET['from'] ?? '');
$to = mysqli_real_escape_string($conn, $_GET['to'] ?? '');

$sql = "SELECT DATE(created_at) as sale_date, COUNT(id) as order_count, COALESCE(SUM(total),0) as day_total
        FROM orders WHERE 1=1";

if ($from && $to) {
    $sql .= " AND DATE(created_at) BETWEEN '$from' AND '$to'";
}

$sql .= " GROUP BY DATE(created_at) ORDER BY sale_date DESC";

$result = mysqli_query($conn, $sql);
$report = [];
while($row = mysqli_fetch_assoc($result)) {
    $report[] = $row;
}

echo json_encode($report, JSON_UNESCAPED_UNICODE);
?>