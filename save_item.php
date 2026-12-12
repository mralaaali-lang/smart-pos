<?php
include 'db.php';
header('Content-Type: text/html; charset=utf-8');

$id = intval($_POST['item_id'] ?? 0);
$name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
$price = floatval($_POST['price'] ?? 0);
$category = intval($_POST['category_id'] ?? 0);
$is_raw = isset($_POST['is_raw']) ? 1 : 0;
$stock = intval($_POST['stock_quantity'] ?? 0);

$imageName = "";
if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $imageName = time() . '_' . preg_replace("/[^a-zA-Z0-9._-]/", "_", $_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $imageName);
}

if($id > 0){
    $sql = "UPDATE items SET name='$name', price='$price', category_id='$category', is_raw='$is_raw', stock_quantity='$stock'";
    if($imageName){ $sql .= ", image='$imageName'"; }
    $sql .= " WHERE id='$id'";
} else {
    $sql = "INSERT INTO items (name, price, category_id, is_raw, stock_quantity, image)
            VALUES ('$name', '$price', '$category', '$is_raw', '$stock', '$imageName')";
}

if(mysqli_query($conn, $sql)){
    echo "تم الحفظ بنجاح ✅";
} else {
    echo "خطأ: " . mysqli_error($conn);
}
?>