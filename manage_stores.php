<?php include 'db.php';
require_once 'auth_guard.php';
require_login();
?>
<div class="settings-wrapper">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2>📦 إدارة المخازن والفروع</h2>
    </div>

    <div class="settings-card">
        <table class="main-table" style="width:100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #eee;">
                    <th style="padding:12px;">كود المخزن</th>
                    <th style="padding:12px;">الاسم</th>
                    <th style="padding:12px;">الهاتف</th>
                    <th style="padding:12px;">العنوان</th>
                    <th style="padding:12px;">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM restaurant_settings");
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['store_code']}</td>
                        <td>{$row['res_name']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['address']}</td>
                        <td>
                            <button onclick='openEditModal(".json_encode($row).")' style='background:none; border:none; cursor:pointer; font-size:18px;'>✏️</button>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<div id="editModal" class="modal-overlay" style="display:none;">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <div id="modalBody"></div>
    </div>
</div>