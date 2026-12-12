<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <h3 style="margin-top:0; color:#333; border-bottom:2px solid #eee; padding-bottom:10px;">📊 مركز التقارير</h3>
    
    <div style="display:flex; gap:10px; margin-bottom:20px; background:#f8f9fa; padding:10px; border-radius:8px;">
        <button onclick="showReportTab('top_items')" class="rep-tab-btn" id="btn_top_items">🏆 الأكثر مبيعاً</button>
        <button onclick="showReportTab('sales_rep')" class="rep-tab-btn" id="btn_sales_rep">💰 تقرير المبيعات</button>
        <button onclick="showReportTab('stock_rep')" class="rep-tab-btn" id="btn_stock_rep">📦 تقرير المخزون</button>
        <button onclick="showReportTab('purchase_rep')" class="rep-tab-btn" id="btn_purchase_rep">🛒 تقرير المشتريات</button>
        <button onclick="showReportTab('suppliers_rep')" class="rep-tab-btn" id="btn_suppliers_rep">🚚 حسابات الموردين</button>
    </div>

    <div id="reportContent" style="min-height:300px; border:1px solid #eee; padding:15px; border-radius:8px;">
        <p style="text-align:center; color:#999; margin-top:50px;">اختر نوع التقرير من الأعلى لعرض البيانات</p>
    </div>
</div>

<style>
    .rep-tab-btn {
        padding: 10px 20px;
        border: none;
        background: white;
        color: #555;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
        border: 1px solid #ddd;
    }
    .rep-tab-btn.active {
        background: #007bff;
        color: white;
        border-color: #007bff;
    }
</style>