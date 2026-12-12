<?php
include 'db.php';
header('Content-Type: text/html; charset=utf-8');

$id = isset($_POST['id']) && !empty($_POST['id']) ? intval($_POST['id']) : null;
$name = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
$image_name = "";

if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $image_name = "cat_" . time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $_FILES['image']['name']);
    if (!file_exists('uploads')) { mkdir('uploads', 0777, true); }
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_name);
}

if ($id) {
    if ($image_name != "") {
        $sql = "UPDATE categories SET name='$name', image='$image_name' WHERE id='$id'";
    } else {
        $sql = "UPDATE categories SET name='$name' WHERE id='$id'";
    }
    $msg = "تم تحديث القسم بنجاح ✅";
} else {
    $sql = "INSERT INTO categories (name, image) VALUES ('$name', '$image_name')";
    $msg = "تم إضافة القسم بنجاح ✅";
}

if (mysqli_query($conn, $sql)) {
    echo $msg;
} else {
    echo "خطأ في قاعدة البيانات: " . mysqli_error($conn);
}
?>