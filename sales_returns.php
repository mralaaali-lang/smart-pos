<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <h3 style="margin-top:0; color:#d32f2f;">🔄 مرتجع مبيعات</h3>
    
    <div style="background:#fff5f5; padding:15px; border-radius:8px; display:flex; gap:10px; align-items:flex-end; border:1px solid #ffcdd2;">
        <div style="flex:1;">
            <label style="display:block; margin-bottom:5px; font-weight:bold;">رقم الفاتورة الأصلية:</label>
            <input type="number" id="return_order_id" placeholder="اكتب رقم الفاتورة هنا..." style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px;">
        </div>
        <button type="button" onclick="fetchOrderForReturn()" style="background:#d32f2f; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; font-weight:bold;">🔍 بحث عن الفاتورة</button>
    </div>
</div>

<div id="returnDetailsContainer" style="margin-top:20px; display:none;">
    <div style="background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-top:4px solid #d32f2f;">
        <h4>📦 محتويات الفاتورة</h4>
        <p style="color:#666; font-size:14px;">حدد الأصناف والكميات المراد إرجاعها:</p>
        
        <table style="width:100%; border-collapse:collapse; text-align:right; margin-top:15px;">
            <thead>
                <tr style="background:#f8f9fa; border-bottom:2px solid #eee;">
                    <th style="padding:10px;">الصنف</th>
                    <th style="padding:10px;">الكمية المباعة</th>
                    <th style="padding:10px;">السعر</th>
                    <th style="padding:10px;">كمية المرتجع</th>
                    <th style="padding:10px;">إجمالي المرتجع</th>
                </tr>
            </thead>
            <tbody id="returnItemsTableBody">
                </tbody>
        </table>

        <div style="margin-top:20px; text-align:left; border-top:1px dashed #ddd; padding-top:15px;">
            <h4 id="totalReturnAmount" style="color:#d32f2f;">إجمالي المبلغ المسترد: 0.00 ج.م</h4>
            <button onclick="processReturn()" style="background:#198754; color:white; border:none; padding:12px 30px; border-radius:5px; cursor:pointer; font-weight:bold; font-size:16px;">✅ إتمام عملية المرتجع</button>
        </div>
    </div>
</div>