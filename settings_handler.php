<?php
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    die(json_encode(['success' => false, 'message' => 'غير مصرح لك']));
}

$res_name = mysqli_real_escape_string($conn, $_POST['res_name'] ?? '');
$store_code = mysqli_real_escape_string($conn, $_POST['store_code'] ?? '');
$email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
$phone = mysqli_real_escape_string($conn, $_POST['phone'] ?? '');
$address = mysqli_real_escape_string($conn, $_POST['address'] ?? '');
$city = mysqli_real_escape_string($conn, $_POST['city'] ?? '');
$header_note = mysqli_real_escape_string($conn, $_POST['header_note'] ?? '');
$footer_note = mysqli_real_escape_string($conn, $_POST['footer_note'] ?? '');

$logo_query = "";
if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
    $file_ext = pathinfo($_FILES["logo"]["name"], PATHINFO_EXTENSION);
    $file_name = "logo_" . time() . "." . $file_ext;
    $target_file = $target_dir . $file_name;
    if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
        $logo_query = ", logo='$file_name'";
    }
}

$check = mysqli_query($conn, "SELECT id FROM restaurant_settings WHERE id=1");
if (mysqli_num_rows($check) == 0) {
    $sql = "INSERT INTO restaurant_settings (id, res_name, store_code, email, phone, address, city, header_note, footer_note)
            VALUES (1, '$res_name', '$store_code', '$email', '$phone', '$address', '$city', '$header_note', '$footer_note')";
} else {
    $sql = "UPDATE restaurant_settings SET
            res_name='$res_name',
            store_code='$store_code',
            email='$email',
            phone='$phone',
            address='$address',
            city='$city',
            header_note='$header_note',
            footer_note='$footer_note'
            $logo_query
            WHERE id=1";
}

if (mysqli_query($conn, $sql)) {
    echo json_encode(['success' => true, 'message' => 'تم تحديث إعدادات المخزن بنجاح ✅']);
} else {
    echo json_encode(['success' => false, 'message' => 'حدث خطأ أثناء الحفظ: ' . mysqli_error($conn)]);
}
?>