<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="padding:10px;">
    <h4 style="color:#007bff; margin-bottom:20px;">💰 تقرير وتحليل المبيعات</h4>

    <div style="display:flex; gap:15px; margin-bottom:20px; background:#f9f9f9; padding:15px; border-radius:8px; border:1px solid #eee;">
        <div>
            <label style="display:block; font-size:12px;">من تاريخ:</label>
            <input type="date" id="sales_from" style="padding:8px; border:1px solid #ddd; border-radius:5px;">
        </div>
        <div>
            <label style="display:block; font-size:12px;">إلى تاريخ:</label>
            <input type="date" id="sales_to" style="padding:8px; border:1px solid #ddd; border-radius:5px;">
        </div>
        <button onclick="loadSalesReport()" style="align-self:flex-end; background:#007bff; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;">🔍 استخراج التقرير</button>
    </div>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; margin-bottom:25px;">
        <div style="background:#e3f2fd; padding:15px; border-radius:10px; border-right:5px solid #007bff;">
            <span style="font-size:14px; color:#555;">إجمالي مبيعات الفترة:</span>
            <h3 id="rep_total_sales" style="margin:5px 0; color:#007bff;">0.00 ج.م</h3>
        </div>
        <div style="background:#e8f5e9; padding:15px; border-radius:10px; border-right:5px solid #2e7d32;">
            <span style="font-size:14px; color:#555;">عدد الفواتير:</span>
            <h3 id="rep_orders_count" style="margin:5px 0; color:#2e7d32;">0</h3>
        </div>
    </div>

    <table style="width:100%; border-collapse:collapse; text-align:right;">
        <thead>
            <tr style="background:#f1f3f5; border-bottom:2px solid #dee2e6;">
                <th style="padding:10px;">التاريخ</th>
                <th style="padding:10px;">عدد العمليات</th>
                <th style="padding:10px;">الإجمالي</th>
            </tr>
        </thead>
        <tbody id="salesRepTableBody">
            </tbody>
    </table>
</div>