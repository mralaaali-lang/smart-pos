<?php
include 'db.php';
require_once 'auth_guard.php';
require_login();

// جلب بعض الإحصائيات السريعة من قاعدة البيانات
$count_items = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM items"))['total'] ?? 0;
$count_categories = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM categories"))['total'] ?? 0;
$total_sales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(total),0) as total FROM orders"))['total'] ?? 0;
?>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; padding: 10px;">
    
    <div style="background: linear-gradient(45deg, #28a745, #85d393); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <h4 style="margin:0;">💰 إجمالي المبيعات</h4>
        <h2 style="margin:10px 0;"><?php echo number_format($total_sales, 2); ?> <small style="font-size:14px;">ج.م</small></h2>
        <p style="margin:0; font-size:12px; opacity:0.8;">مجموع فواتير الكاشير</p>
    </div>

    <div style="background: linear-gradient(45deg, #007bff, #66b0ff); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <h4 style="margin:0;">📦 الأصناف المسجلة</h4>
        <h2 style="margin:10px 0;"><?php echo $count_items; ?></h2>
        <p style="margin:0; font-size:12px; opacity:0.8;">صنف في المنيو والمخزن</p>
    </div>

    <div style="background: linear-gradient(45deg, #fd7e14, #ffb06b); color: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <h4 style="margin:0;">🗂️ عدد الأقسام</h4>
        <h2 style="margin:10px 0;"><?php echo $count_categories; ?></h2>
        <p style="margin:0; font-size:12px; opacity:0.8;">تصنيفات المنيو الحالية</p>
    </div>

</div>

<div style="margin-top: 30px; background: white; padding: 20px; border-radius: 12px; border: 1px solid #eee;">
    <h3 style="margin-top:0;">🚀 اختصارات سريعة</h3>
    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
        <button onclick="showTab('items')" style="padding: 10px 20px; cursor: pointer; border-radius: 5px; border: 1px solid #007bff; background: transparent; color: #007bff;">إضافة صنف جديد</button>
        <button onclick="showTab('orders')" style="padding: 10px 20px; cursor: pointer; border-radius: 5px; border: 1px solid #28a745; background: transparent; color: #28a745;">مراجعة المبيعات</button>
        <button onclick="showTab('purchase_inv')" style="padding: 10px 20px; cursor: pointer; border-radius: 5px; border: 1px solid #6f42c1; background: transparent; color: #6f42c1;">تسجيل مشتريات</button>
    </div>
</div>