<?php require_once 'auth_guard.php'; require_role_page(['admin', 'manager']); ?>
<h4 style="color:#d32f2f;">🚨 تقرير النواقص (أصناف شارفت على الانتهاء)</h4>
<table style="width:100%; border-collapse:collapse; margin-top:10px;">
    <thead>
        <tr style="background:#fff5f5;">
            <th style="padding:10px; border:1px solid #eee;">الصنف</th>
            <th style="padding:10px; border:1px solid #eee;">الكمية الحالية</th>
            <th style="padding:10px; border:1px solid #eee;">الحالة</th>
        </tr>
    </thead>
    <tbody id="stockRepBody">
        </tbody>
</table>

<script>
function loadStockReport() {
    fetch('get_items.php') // سنستخدم نفس الملف السابق
    .then(r => r.json())
    .then(data => {
        const tbody = document.getElementById('stockRepBody');
        // فلترة الأصناف التي كميتها أقل من 10 مثلاً
        const lowStock = data.filter(i => i.stock_quantity <= 10);
        
        tbody.innerHTML = lowStock.map(i => `
            <tr>
                <td style="padding:10px; border:1px solid #eee;">${i.name}</td>
                <td style="padding:10px; border:1px solid #eee; color:red; font-weight:bold;">${i.stock_quantity}</td>
                <td style="padding:10px; border:1px solid #eee;">⚠️ يحتاج طلب</td>
            </tr>
        `).join('');
    });
}
loadStockReport(); // تشغيلها فوراً
</script>