<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();
header('Content-Type: application/json');

// أضفنا حقل image للاستعلام
$sql = "SELECT id, name, price, category_id, image FROM items WHERE is_active = 1";
$result = mysqli_query($conn, $sql);

$items = [];
while($row = mysqli_fetch_assoc($result)) {
    $row['id'] = (int)$row['id'];
    $row['price'] = (float)$row['price'];
    $row['image'] = !empty($row['image']) ? $row['image'] : 'default.png';
    $items[] = $row;
}
echo json_encode($items, JSON_UNESCAPED_UNICODE);
?>