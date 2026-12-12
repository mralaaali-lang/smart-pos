<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<div style="background:white; border:1px solid #ddd; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <h3 style="margin-top:0; color:#333; display:flex; align-items:center; gap:10px;">
        📂 إدارة أقسام المنيو
    </h3>
    
    <form id="catForm" style="display:flex; flex-wrap:wrap; gap:15px; background:#f9f9f9; padding:20px; border-radius:8px; align-items:flex-end;">
        <input type="hidden" id="cat_edit_id" name="id">

        <div style="flex:2; min-width:200px;">
            <label style="display:block; margin-bottom:8px; font-weight:bold;">اسم القسم:</label>
            <input type="text" id="cat_name" name="name" placeholder="مثلاً: مشويات، مشروبات..." 
                   style="width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; box-sizing:border-box;">
        </div>
        
        <div style="flex:1; min-width:200px;">
            <label style="display:block; margin-bottom:8px; font-weight:bold;">صورة القسم:</label>
            <input type="file" id="cat_image" name="image" accept="image/*"
                   style="width:100%; padding:7px; border:1px solid #ccc; border-radius:5px; background:white;">
        </div>

        <button type="button" id="submitBtn" onclick="saveCategory()" 
                style="background:#198754; color:white; border:none; padding:11px 25px; cursor:pointer; border-radius:5px; font-weight:bold; transition:0.3s;">
            ✅ حفظ القسم
        </button>
    </form>
</div>

<div style="margin-top:25px; background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; flex-wrap:wrap; gap:10px;">
        <h4 style="margin:0; color:#666;">📋 الأقسام المسجلة حالياً</h4>
        
        <input type="text" oninput="searchCategories(this.value)" placeholder="🔍 ابحث عن قسم..." 
               style="width:250px; padding:8px 12px; border:1px solid #ddd; border-radius:20px; outline:none;">
    </div>

    <div style="overflow-x:auto;">
        <table id="categoriesTable" style="width:100%; border-collapse:collapse; text-align:right;">
            <thead>
                <tr style="background:#f1f3f5; border-bottom:2px solid #dee2e6;">
                    <th style="padding:12px;">الصورة</th>
                    <th style="padding:12px;">اسم القسم</th>
                    <th style="padding:12px; text-align:center;">إجراءات</th>
                </tr>
            </thead>
            <tbody id="categoriesTableBody">
                </tbody>
        </table>
    </div>
</div>