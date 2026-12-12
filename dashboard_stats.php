<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json; charset=utf-8');

$days = isset($_GET['days']) ? min(max(intval($_GET['days']), 1), 90) : 7;
$date_filter = isset($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date']) ? $_GET['date'] : null;

$today = floatval(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) as total FROM orders WHERE DATE(created_at) = CURDATE()"))['total'] ?? 0);
$yesterday = floatval(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) as total FROM orders WHERE DATE(created_at) = SUBDATE(CURDATE(),1)"))['total'] ?? 0);
$orders_count = intval(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(id) as count FROM orders WHERE DATE(created_at) = CURDATE()"))['count'] ?? 0);
$month_total = floatval(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) as t FROM orders WHERE MONTH(created_at)=MONTH(CURDATE()) AND YEAR(created_at)=YEAR(CURDATE())"))['t'] ?? 0);
$avg_order = floatval(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(AVG(total),0) as a FROM orders WHERE DATE(created_at)=CURDATE()"))['a'] ?? 0);

$top_item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT i.name, COALESCE(SUM(oi.quantity),0) as qty FROM order_items oi JOIN items i ON i.id=oi.item_id JOIN orders o ON o.id=oi.order_id WHERE DATE(o.created_at)=CURDATE() GROUP BY oi.item_id, i.name ORDER BY qty DESC LIMIT 1"));

$low_stock = [];
$stock_res = mysqli_query($conn, "SELECT id, name, stock_quantity, cost FROM items WHERE stock_quantity <= 5 ORDER BY stock_quantity ASC LIMIT 10");
while($row = mysqli_fetch_assoc($stock_res)) { $low_stock[] = $row; }

$recent = [];
$recent_res = mysqli_query($conn, "SELECT id, total, TIME(created_at) as time FROM orders ORDER BY id DESC LIMIT 5");
while($row = mysqli_fetch_assoc($recent_res)) { $recent[] = $row; }

$chart = [];
$chart_res = mysqli_query($conn, "SELECT DATE(created_at) as d, COALESCE(SUM(total),0) as t FROM orders GROUP BY DATE(created_at) ORDER BY d DESC LIMIT $days");
while($row = mysqli_fetch_assoc($chart_res)) { $chart[] = ['date' => $row['d'], 'total' => floatval($row['t'])]; }

$top_items = [];
$ti_res = mysqli_query($conn, "SELECT i.name, COALESCE(SUM(oi.quantity),0) as qty FROM order_items oi JOIN items i ON i.id=oi.item_id JOIN orders o ON o.id=oi.order_id WHERE o.created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY oi.item_id, i.name ORDER BY qty DESC LIMIT 5");
while($row = mysqli_fetch_assoc($ti_res)) { $top_items[] = $row; }

$week_avg = floatval(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(AVG(daily),0) as avg FROM (SELECT DATE(created_at) as d, COALESCE(SUM(total),0) as daily FROM orders WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) GROUP BY DATE(created_at)) as sub"))['avg'] ?? 0);

$monthly_target_val = 500000;

$growth = 0;
if ($yesterday > 0) {
    $growth = round((($today - $yesterday) / $yesterday) * 100, 1);
}

$date_sales = null;
if ($date_filter) {
    $date_sales = floatval(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) as t FROM orders WHERE DATE(created_at)='$date_filter'"))['t'] ?? 0);
}

echo json_encode([
    'today' => number_format($today, 2),
    'growth' => $growth,
    'orders_count' => $orders_count,
    'month_total' => number_format($month_total, 2),
    'avg_order' => number_format($avg_order, 2),
    'top_item' => $top_item ? $top_item['name'] : 'لا يوجد',
    'top_item_qty' => $top_item ? intval($top_item['qty']) : 0,
    'low_stock' => $low_stock,
    'recent' => $recent,
    'chart' => array_reverse($chart),
    'top_items' => $top_items,
    'week_avg' => number_format($week_avg, 2),
    'monthly_target' => $monthly_target_val,
    'date_sales' => $date_sales
], JSON_UNESCAPED_UNICODE);
