<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <h3 style="margin-top:0; color:#333;">🚚 إدارة الموردين</h3>
    
    <form id="supplierForm" style="display:flex; flex-wrap:wrap; gap:10px; background:#f8f9fa; padding:15px; border-radius:8px;">
        <input type="hidden" id="sup_id">
        <input type="text" id="sup_name" placeholder="اسم المورد أو الشركة" style="flex:2; padding:10px; border:1px solid #ddd; border-radius:5px;">
        <input type="text" id="sup_phone" placeholder="رقم الهاتف" style="flex:1; padding:10px; border:1px solid #ddd; border-radius:5px;">
        <input type="text" id="sup_address" placeholder="العنوان" style="flex:2; padding:10px; border:1px solid #ddd; border-radius:5px;">
        <button type="button" onclick="saveSupplier()" style="background:#198754; color:white; border:none; padding:10px 25px; cursor:pointer; border-radius:5px; font-weight:bold;">✅ حفظ المورد</button>
    </form>
</div>

<div style="margin-top:20px; background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <div style="margin-bottom:15px;">
        <input type="text" oninput="filterTable('suppliersTable', this.value)" placeholder="🔍 بحث في الموردين..." style="width:100%; max-width:300px; padding:10px 14px; border:1px solid #ddd; border-radius:8px; font-family:Cairo;">
    </div>
    <table id="suppliersTable" style="width:100%; border-collapse:collapse; text-align:right;">
        <thead>
            <tr style="background:#f1f3f5; border-bottom:2px solid #dee2e6;">
                <th style="padding:12px;">اسم المورد</th>
                <th style="padding:12px;">الهاتف</th>
                <th style="padding:12px;">العنوان</th>
                <th style="padding:12px; text-align:center;">إجراءات</th>
            </tr>
        </thead>
        <tbody id="supplierTableBody">
            </tbody>
    </table>
</div>