<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h3 style="margin:0; color:#333;">🧾 سجل فواتير المبيعات</h3>
        <div style="display:flex; gap:10px;">
            <input type="date" id="filter_date" onchange="filterOrders()" style="padding:8px; border:1px solid #ddd; border-radius:5px;">
            <button onclick="loadOrders()" style="background:#007bff; color:white; border:none; padding:8px 15px; border-radius:5px; cursor:pointer;">🔄 تحديث</button>
        </div>
    </div>

    <div style="overflow-x:auto;">
        <div style="margin-bottom:15px;">
            <input type="text" oninput="filterTable('ordersTable', this.value)" placeholder="🔍 بحث في الفواتير..." style="width:100%; max-width:300px; padding:10px 14px; border:1px solid #ddd; border-radius:8px; font-family:Cairo;">
        </div>
        <table id="ordersTable" style="width:100%; border-collapse:collapse; text-align:right;">
            <thead>
                <tr style="background:#f1f3f5; border-bottom:2px solid #dee2e6;">
                    <th style="padding:12px;">رقم الفاتورة</th>
                    <th style="padding:12px;">التاريخ والوقت</th>
                    <th style="padding:12px;">طريقة الدفع</th>
                    <th style="padding:12px;">الضريبة</th>
                    <th style="padding:12px;">الإجمالي</th>
                    <th style="padding:12px; text-align:center;">إجراءات</th>
                </tr>
            </thead>
            <tbody id="ordersTableBody">
                </tbody>
        </table>
    </div>
</div>