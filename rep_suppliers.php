<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="padding:10px;">
    <h4 style="color:#198754; margin-bottom:20px;">🚚 كشف حسابات الموردين</h4>

    <table style="width:100%; border-collapse:collapse; text-align:right;">
        <thead>
            <tr style="background:#e8f5e9; border-bottom:2px solid #2e7d32;">
                <th style="padding:12px;">اسم المورد</th>
                <th style="padding:12px;">عدد الفواتير</th>
                <th style="padding:12px;">إجمالي المشتريات</th>
                <th style="padding:12px;">آخر توريد</th>
            </tr>
        </thead>
        <tbody id="suppliersRepTableBody">
            </tbody>
    </table>
</div>