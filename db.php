<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// إعدادات الاتصال بالسيرفر المحلي (XAMPP / WAMP)
$host = "localhost"; 
$user = "root"; 
$pass = ""; 
$dbname = "smart_pos_db"; // اسم قاعدة البيانات الجديد على جهازك

// إنشاء الاتصال
$conn = mysqli_connect($host, $user, $pass, $dbname);

// فحص الاتصال وإظهار الخطأ بوضوح في بيئة التطوير
if (!$conn) { 
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error()); 
}

// ضبط الترميز لدعم اللغة العربية
mysqli_set_charset($conn, "utf8mb4");

// جلب إعدادات النظام (الاسم واللوجو)
$res_info_query = mysqli_query($conn, "SELECT * FROM restaurant_settings WHERE id=1");

if ($res_info_query && mysqli_num_rows($res_info_query) > 0) {
    $res_info = mysqli_fetch_assoc($res_info_query);
    $system_name = $res_info['res_name'] ?? "Smart POS";
    $system_logo = !empty($res_info['logo']) ? "uploads/" . $res_info['logo'] : "assets/logo.svg";
} else {
    // قيم افتراضية في حالة عدم وجود بيانات في الجدول بعد
    $system_name = "Smart POS";
    $system_logo = "assets/default_logo.png";
}

// دالة تنظيف البيانات للحماية
function clean($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim($data));
}
?>