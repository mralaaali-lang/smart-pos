<?php
include 'db.php';
require_once 'auth_guard.php';
require_login_page();

if (!isset($_GET['id'])) { die("رقم الفاتورة غير موجود"); }
$order_id = intval($_GET['id']);

// 1. جلب بيانات الأوردر الرئيسي
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE id = $order_id");
$order = mysqli_fetch_assoc($order_query);

if (!$order) { die("الفاتورة غير موجودة في قاعدة البيانات"); }

// 2. جلب أصناف الأوردر
$items_query = mysqli_query($conn, "
    SELECT oi.*, i.name 
    FROM order_items oi 
    JOIN items i ON oi.item_id = i.id 
    WHERE oi.order_id = $order_id
");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        body { width: 80mm; margin: 0; padding: 10px; font-family: 'Cairo', sans-serif; }
        .center { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border-bottom: 1px solid #eee; padding: 8px; font-size: 14px; }
        .total { font-weight: bold; font-size: 16px; margin-top: 15px; border-top: 2px solid #000; padding-top: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print();">
    <div class="center">
        <h2><?php echo $system_name; ?></h2>
        <p>فاتورة مبيعات #<?php echo $order_id; ?></p>
        <p><?php echo $order['created_at']; ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th align="right">الصنف</th>
                <th>الكمية</th>
                <th align="left">السعر</th>
            </tr>
        </thead>
        <tbody>
            <?php while($item = mysqli_fetch_assoc($items_query)): ?>
            <tr>
                <td><?php echo $item['name']; ?></td>
                <td align="center"><?php echo $item['quantity']; ?></td>
                <td align="left"><?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="total">
        <div style="display:flex; justify-content: space-between;">
            <span>الإجمالي النهائي:</span>
            <span><?php echo number_format($order['total'], 2); ?> ج.م</span>
        </div>
    </div>

    <div class="center" style="margin-top:20px;">
        <p>شكراً لزيارتكم!</p>
        <button class="no-print" onclick="window.close()">إغلاق</button>
    </div>
</body>
</html>