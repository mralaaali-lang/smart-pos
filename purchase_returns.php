<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <h3 style="margin-top:0; color:#ff9800;">🔄 مرتجع مشتريات (إرجاع للمورد)</h3>
    
    <div style="background:#fffcf5; padding:15px; border-radius:8px; display:flex; gap:10px; align-items:flex-end; border:1px solid #ffe0b2;">
        <div style="flex:1;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">رقم فاتورة الشراء الأصلية:</label>
            <input type="number" id="return_purchase_id" placeholder="اكتب رقم فاتورة المشتريات..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
        </div>
        <button type="button" onclick="fetchPurchaseForReturn()" style="background:#ff9800; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; font-weight:bold;">🔍 بحث عن الفاتورة</button>
    </div>
</div>

<div id="pReturnDetailsContainer" style="margin-top:20px; display:none;">
    <div style="background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top:4px solid #ff9800;">
        <h4>📦 محتويات فاتورة المشتريات</h4>
        
        <table style="width:100%; border-collapse:collapse; text-align:right; margin-top:15px;">
            <thead>
                <tr style="background:#f8f9fa; border-bottom:2px solid #eee;">
                    <th style="padding:10px;">الصنف</th>
                    <th style="padding:10px;">الكمية المشتراة</th>
                    <th style="padding:10px;">سعر التكلفة</th>
                    <th style="padding:10px;">كمية المرتجع</th>
                    <th style="padding:10px;">إجمالي المرتجع</th>
                </tr>
            </thead>
            <tbody id="pReturnItemsTableBody"></tbody>
        </table>

        <div style="margin-top:20px; text-align:left; border-top:1px dashed #ddd; padding-top:15px;">
            <h4 id="totalPReturnAmount" style="color:#e65100;">إجمالي المبلغ المسترد: 0.00 ج.م</h4>
            <button onclick="processPurchaseReturn()" style="background:#198754; color:white; border:none; padding:12px 30px; border-radius:5px; cursor:pointer; font-weight:bold;">✅ إتمام مرتجع المشتريات</button>
        </div>
    </div>
</div>