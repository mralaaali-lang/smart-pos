<?php require_once 'auth_guard.php'; require_role_page(['admin']); ?>
<div style="background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <h3 style="margin-top:0; color:#333;">👥 إدارة مستخدمين النظام</h3>
    
    <form id="userForm" style="display:flex; flex-wrap:wrap; gap:10px; background:#f8f9fa; padding:15px; border-radius:8px; border:1px solid #eee;">
        <input type="hidden" id="user_id">
        <input type="text" id="u_fullname" placeholder="الاسم الكامل" style="flex:2; padding:10px; border:1px solid #ddd; border-radius:5px;">
        <input type="text" id="u_username" placeholder="اسم المستخدم (Login)" style="flex:1; padding:10px; border:1px solid #ddd; border-radius:5px;">
        <input type="password" id="u_password" placeholder="كلمة المرور" style="flex:1; padding:10px; border:1px solid #ddd; border-radius:5px;">
        
        <select id="u_role" style="flex:1; padding:10px; border:1px solid #ddd; border-radius:5px;">
            <option value="cashier">كاشير</option>
            <option value="manager">مدير</option>
            <option value="admin">أدمن (صلاحية كاملة)</option>
        </select>
        
        <button type="button" onclick="saveUser()" style="background:#0d6efd; color:white; border:none; padding:10px 25px; cursor:pointer; border-radius:5px; font-weight:bold;">👤 حفظ المستخدم</button>
    </form>
</div>

<div style="margin-top:20px; background:white; border-radius:10px; padding:20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <div style="margin-bottom:15px;">
        <input type="text" oninput="filterTable('usersTable', this.value)" placeholder="🔍 بحث في المستخدمين..." style="width:100%; max-width:300px; padding:10px 14px; border:1px solid #ddd; border-radius:8px; font-family:Cairo;">
    </div>
    <table id="usersTable" style="width:100%; border-collapse:collapse; text-align:right;">
        <thead>
            <tr style="background:#f1f3f5; border-bottom:2px solid #dee2e6;">
                <th style="padding:12px;">الاسم</th>
                <th style="padding:12px;">اسم المستخدم</th>
                <th style="padding:12px;">الصلاحية</th>
                <th style="padding:12px; text-align:center;">إجراءات</th>
            </tr>
        </thead>
        <tbody id="userTableBody">
            </tbody>
    </table>
</div>