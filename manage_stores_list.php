<?php include 'db.php';
require_once 'auth_guard.php';
require_login();
?>
<div class="settings-wrapper">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2 style="color:#333;">📦 إدارة المخازن والفروع</h2>
        <button onclick="showTab('add_new_store')" class="save-btn" style="margin:0; padding:10px 20px;">➕ إضافة مخزن جديد</button>
    </div>

    <div class="settings-card" style="overflow-x:auto;">
        <table style="width:100%; border-collapse: collapse; text-align: right;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
                    <th style="padding:15px;">كود المخزن</th>
                    <th style="padding:15px;">اسم المطعم/الفرع</th>
                    <th style="padding:15px;">الهاتف</th>
                    <th style="padding:15px;">العنوان</th>
                    <th style="padding:15px;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM restaurant_settings");
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr style='border-bottom: 1px solid #eee;'>
                        <td style='padding:15px;'>{$row['store_code']}</td>
                        <td style='padding:15px; font-weight:bold;'>{$row['res_name']}</td>
                        <td style='padding:15px;'>{$row['phone']}</td>
                        <td style='padding:15px;'>{$row['address']}</td>
                        <td style='padding:15px;'>
                            <button onclick='openEditSettings({$row['id']})' style='background:none; border:none; cursor:pointer; font-size:18px;'>✏️</button>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>