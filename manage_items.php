<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="background:white; border:1px solid #ddd; border-radius:8px; padding:20px;">
    <h3>🗂️ كارت الصنف</h3>
    <form id="itemForm" style="display:grid; grid-template-columns: 1.5fr 1fr; gap:20px; text-align:right;">
        <div style="display:grid; gap:12px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <input type="checkbox" id="is_raw">
                <label>مادة خام (مخزنية)</label>
            </div>
            
            <input type="hidden" id="item_id">
            <input type="text" id="item_name" placeholder="اسم الصنف" style="padding:10px; border:1px solid #ccc; border-radius:5px;">
            
            <select id="category_id" style="padding:10px; border:1px solid #ccc; border-radius:5px;">
                <option value="">-- اختر القسم --</option>
            </select>

            <div style="display:flex; gap:10px;">
                <input type="number" id="item_price" placeholder="سعر البيع" style="padding:10px; flex:1; border:1px solid #ccc; border-radius:5px;">
                <input type="number" id="item_stock" placeholder="الكمية الحالية" style="padding:10px; flex:1; border:1px solid #ccc; border-radius:5px;">
            </div>

            <input type="file" id="item_image" onchange="previewImage(this)" style="padding:5px;">
            
            <button type="button" onclick="saveItem()" class="action-btn" style="background:#198754; color:white; padding:12px; border:none; cursor:pointer; font-weight:bold; border-radius:5px;">✅ حفظ الصنف</button>
        </div>

        <div style="border-right:1px solid #eee; display:flex; flex-direction:column; align-items:center; justify-content:center;">
            <div id="imagePreview" style="width:150px; height:150px; border:2px dashed #ddd; display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden; border-radius:10px;">
                <img id="previewImg" src="" style="max-width:100%; max-height:100%; display:none;">
                <span id="previewTxt" style="color:#999;">صورة الصنف</span>
            </div>
        </div>
    </form>
</div>

<div class="card" style="margin-top:20px; background:white; padding:15px; border-radius:8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
        <h3 style="margin:0;">📋 قائمة الأصناف المسجلة</h3>
        <input type="text" placeholder="🔍 بحث في الأصناف..." oninput="filterTable('itemsTable', this.value)" style="padding:10px 14px; border:1px solid #ddd; border-radius:8px; width:250px; font-family:Cairo;">
    </div>
    
    <table id="itemsTable" style="width:100%; text-align:right; border-collapse:collapse;">
        <thead>
            <tr style="background:#f8f9fa; border-bottom:2px solid #eee;">
                <th style="padding:12px;">الصورة</th>
                <th style="padding:12px;">الاسم</th>
                <th style="padding:12px;">القسم</th>
                <th style="padding:12px;">السعر</th>
                <th style="padding:12px;">المخزون</th>
                <th style="padding:12px; text-align:center;">إجراءات</th>
            </tr>
        </thead>
        <tbody id="itemsTableBody">
            </tbody>
    </table>
</div>