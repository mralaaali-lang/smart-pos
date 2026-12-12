<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <h3 style="margin-top:0; color:#333;">🛒 تسجيل فاتورة مشتريات (توريد)</h3>
    
    <form id="purchaseForm" style="display:grid; grid-template-columns: 1fr 1fr; gap:15px; background:#f8f9fa; padding:20px; border-radius:8px;">
        <div>
            <label>المورد:</label>
            <select id="p_supplier" style="width:100%; padding:10px; margin-top:5px;"></select>
        </div>
        <div>
            <label>المخزن المستلم:</label>
            <select id="p_store" style="width:100%; padding:10px; margin-top:5px;"></select>
        </div>
        <div style="grid-column: span 2;">
            <label>البحث عن صنف (مادة خام):</label>
            <select id="p_item" style="width:100%; padding:10px; margin-top:5px;"></select>
        </div>
        <div style="display:flex; gap:10px; grid-column: span 2;">
            <input type="number" id="p_qty" placeholder="الكمية" style="flex:1; padding:10px;">
            <input type="number" id="p_cost" placeholder="سعر التكلفة" style="flex:1; padding:10px;">
            <button type="button" onclick="addToPurchaseList()" style="background:#28a745; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer;">➕ إضافة للفاتورة</button>
        </div>
    </form>

    <table style="width:100%; margin-top:20px; border-collapse:collapse;">
        <thead>
            <tr style="background:#eee;">
                <th style="padding:10px;">الصنف</th>
                <th style="padding:10px;">الكمية</th>
                <th style="padding:10px;">التكلفة</th>
                <th style="padding:10px;">الإجمالي</th>
            </tr>
        </thead>
        <tbody id="purchaseListBody"></tbody>
    </table>

    <div style="text-align:left; margin-top:20px;">
        <button onclick="saveFullPurchaseInvoice()" style="background:#007bff; color:white; border:none; padding:12px 30px; border-radius:5px; cursor:pointer; font-weight:bold;">✅ حفظ الفاتورة بالكامل</button>
    </div>
</div>