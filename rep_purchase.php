<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="padding:10px;">
    <h4 style="color:#6f42c1; margin-bottom:20px;">🛒 تقرير المشتريات</h4>

    <table style="width:100%; border-collapse:collapse; text-align:right;">
        <thead>
            <tr style="background:#f3f0ff; border-bottom:2px solid #d1c4e9;">
                <th style="padding:12px;">رقم الفاتورة</th>
                <th style="padding:12px;">التاريخ</th>
                <th style="padding:12px;">إجمالي المشتريات</th>
            </tr>
        </thead>
        <tbody id="purchaseRepTableBody">
        </tbody>
    </table>
</div>
