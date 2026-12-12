<?php
header('Content-Type: application/json');
include 'db.php';
require_once 'auth_guard.php';
require_login();

if (!$conn) {
    die(json_encode(["error" => "Connection failed: " . mysqli_connect_error()]));
}

$query = "SELECT id, name, phone FROM suppliers";
$result = mysqli_query($conn, $query);

if (!$result) {
    die(json_encode(["error" => "Query failed: " . mysqli_error($conn)]));
}

$suppliers = [];
while ($row = mysqli_fetch_assoc($result)) {
    $suppliers[] = $row;
}

echo json_encode($suppliers);
?>