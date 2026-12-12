<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="padding:10px;">
    <h4 style="color:#6f42c1; margin-bottom:20px;">🏆 الأصناف الأكثر طلباً (الأعلى مبيعاً)</h4>

    <div style="display:flex; gap:10px; margin-bottom:20px;">
        <select id="top_items_limit" onchange="loadTopItemsReport()" style="padding:8px; border-radius:5px; border:1px solid #ddd;">
            <option value="5">أفضل 5 أصناف</option>
            <option value="10" selected>أفضل 10 أصناف</option>
            <option value="20">أفضل 20 صنف</option>
        </select>
        <button onclick="loadTopItemsReport()" style="background:#6f42c1; color:white; border:none; padding:8px 15px; border-radius:5px; cursor:pointer;">🔄 تحديث</button>
    </div>

    <table style="width:100%; border-collapse:collapse; text-align:right;">
        <thead>
            <tr style="background:#f3f0ff; border-bottom:2px solid #d1c4e9;">
                <th style="padding:12px;">ترتيب</th>
                <th style="padding:12px;">اسم الصنف</th>
                <th style="padding:12px;">الكمية المباعة</th>
                <th style="padding:12px;">إجمالي الإيراد</th>
            </tr>
        </thead>
        <tbody id="topItemsTableBody">
            </tbody>
    </table>
</div>