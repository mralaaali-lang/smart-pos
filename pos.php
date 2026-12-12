<?php 
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
include 'db.php'; 
require_once 'auth_guard.php';

// --- الجزء المضاف: جلب اسم ولوجو المطعم من الإعدادات ---
$settings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM restaurant_settings WHERE id=1"));
$res_name = $settings['res_name'] ?? "مطعم علاء علي ";
$res_logo = !empty($settings['logo']) ? "uploads/".$settings['logo'] : "assets/default_logo.png";
// -----------------------------------------------------

$cat_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY id ASC");
$item_result = mysqli_query($conn, "SELECT items.* FROM items WHERE is_active = 1");
$db_menu = [];
while($row = mysqli_fetch_assoc($item_result)) { $db_menu[] = $row; }
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo $system_name; ?> - النظام الذكي</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #6c5ce7; --bg: #f4f6fb; }
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Cairo', sans-serif; }
        body { background: var(--bg); display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
        
        .header { background: linear-gradient(135deg, #667eea, #764ba2); padding: 12px 25px; color: white; box-shadow: 0 4px 20px rgba(102,126,234,0.3); z-index: 100; display: flex; justify-content: space-between; align-items: center; transition: 0.3s; }
        .header-left { display: flex; align-items: center; gap: 12px; }
        .header-left img { width: 34px; height: 34px; border-radius: 8px; padding: 4px; background: rgba(255,255,255,0.2); }
        .header-left h2 { margin:0; font-weight: 800; font-size: 18px; }
        .user-actions { display: flex; align-items: center; gap: 15px; }
        .welcome-text { font-weight: 600; font-size: 13px; opacity: 0.9; }
        
        .theme-btn { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2); color: white; padding: 7px 15px; border-radius: 10px; cursor: pointer; font-weight: 700; font-size: 13px; transition: 0.3s; }
        .theme-btn:hover { background: rgba(255,255,255,0.25); }

        #themePanel { display: none; position: absolute; top: 55px; left: 20px; background: white; padding: 10px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); z-index: 1000; min-width: 150px; }
        .color-opt { display: flex; align-items: center; gap: 10px; padding: 10px; cursor: pointer; border-radius: 8px; font-weight: 700; font-size: 13px; color: #333; transition: 0.2s; }
        .color-opt:hover { background: #f0f2f5; }
        .dot { width: 12px; height: 12px; border-radius: 50%; }

        .pos-container { display: flex; flex: 1; overflow: hidden; padding: 20px; gap: 20px; }

        /* منطقة الأقسام */
        .sidebar-cats { width: 110px; display: flex; flex-direction: column; gap: 12px; overflow-y: auto; }
        .cat-btn { background: white; padding: 18px 5px; border-radius: 15px; text-align: center; cursor: pointer; font-weight: 700; font-size: 13px; border: 2px solid transparent; transition: 0.3s; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .cat-btn.active { border-color: var(--primary); color: var(--primary); background: #f0f3ff; }

        /* منطقة المنتجات مع التفاعل */
        .items-grid { flex: 1; display: grid; grid-template-columns: repeat(auto-fill, minmax(155px, 1fr)); gap: 20px; overflow-y: auto; align-content: start; padding: 5px; }
        .item-card { background: white; border-radius: 20px; padding: 15px; text-align: center; cursor: pointer; box-shadow: 0 5px 15px rgba(0,0,0,0.04); border: 1px solid #eee; transition: 0.3s ease; }
        .item-card:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(0,0,0,0.1); border-color: var(--primary); }
        .item-card img { width: 100%; height: 100px; object-fit: cover; border-radius: 15px; }
        .item-name { display: block; margin: 10px 0 5px; font-weight: 700; font-size: 15px; }
        .item-price { color: var(--primary); font-weight: 900; font-size: 16px; }

        /* قسم الفاتورة */
        .invoice-section { width: 390px; background: white; border-radius: 25px; display: flex; flex-direction: column; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
        .invoice-header { padding: 25px; font-weight: 900; font-size: 19px; color: var(--primary); border-bottom: 1px solid #f5f5f5; }
        
        .cart-list { flex: 1; overflow-y: auto; padding: 20px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 12px 0; border-bottom: 1px solid #fcfcfc; }
        .qty-badge { background: var(--primary); color: white; padding: 2px 8px; border-radius: 10px; font-size: 12px; margin-right: 5px; }

        .checkout-box { padding: 25px; background: #fafafa; border-radius: 0 0 25px 25px; }
        .summary-row { display: flex; justify-content: space-between; font-size: 14px; color: #777; margin-bottom: 12px; font-weight: 600; }
        
        .pay-methods { display: flex; gap: 10px; margin: 20px 0; }
        .method-btn { flex: 1; padding: 12px; border-radius: 12px; border: 1px solid #ddd; text-align: center; cursor: pointer; font-weight: 700; transition: 0.3s; background: white; }
        .method-btn.active { border-color: var(--primary); color: var(--primary); box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

        .total-row { display: flex; justify-content: space-between; align-items: center; margin-top: 10px; font-size: 24px; font-weight: 900; color: var(--primary); }
        
        .btn-pay { width: 100%; background: var(--primary); color: white; border: none; padding: 20px; border-radius: 18px; font-weight: 900; font-size: 19px; cursor: pointer; margin-top: 20px; transition: 0.3s; }
        .btn-pay:hover { opacity: 0.9; transform: scale(0.98); }
    </style>
    <script src="csrf.js"></script>
</head>
<body>

    <div class="header" id="posHeader">
        <div class="header-left">
            <img src="<?php echo $system_logo; ?>" alt="Logo">
            <h2><?php echo $res_name; ?></h2>
        </div>
        <div class="user-actions">
            <span class="welcome-text">👋 <?php echo $_SESSION['full_name'] ?? 'علي'; ?></span>
            <button class="theme-btn" onclick="toggleThemePanel(event)">🎨 الثيم</button>
            <a href="logout.php" style="color:white; text-decoration:none; font-weight:700; font-size:13px; background:rgba(255,255,255,0.15); padding:7px 18px; border-radius:10px;">🚪 خروج</a>
        </div>
    </div>

    <div id="themePanel">
        <div class="color-opt" onclick="changeTheme('#5d5fef')"><div class="dot" style="background:#5d5fef"></div> أرجواني</div>
        <div class="color-opt" onclick="changeTheme('#e67e22')"><div class="dot" style="background:#e67e22"></div> برتقالي</div>
        <div class="color-opt" onclick="changeTheme('#27ae60')"><div class="dot" style="background:#27ae60"></div> أخضر</div>
        <div class="color-opt" onclick="changeTheme('#e74c3c')"><div class="dot" style="background:#e74c3c"></div> أحمر</div>
    </div>

    <div class="pos-container">
        <div class="sidebar-cats">
            <div class="cat-btn active" onclick="filterMenu('all', this)">الكل</div>
            <?php while($cat = mysqli_fetch_assoc($cat_result)): ?>
                <div class="cat-btn" onclick="filterMenu('<?php echo $cat['id']; ?>', this)"><?php echo $cat['name']; ?></div>
            <?php endwhile; ?>
        </div>

        <div class="items-grid">
            <?php foreach($db_menu as $item): ?>
                <div class="item-card p-node" data-cat="<?php echo $item['category_id']; ?>" onclick='addToCart(<?php echo json_encode($item); ?>)'>
                    <img src="uploads/<?php echo $item['image']; ?>" onerror="this.src='https://via.placeholder.com/150'">
                    <span class="item-name"><?php echo $item['name']; ?></span>
                    <span class="item-price"><?php echo number_format($item['price'], 2); ?> ج.م</span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="invoice-section">
            <div class="invoice-header">الطلب الحالي</div>
            <div class="cart-list" id="cartItems"></div>
            <div class="checkout-box">
                <div class="summary-row"><span>المجموع الفرعي</span> <span id="subtotalDisplay">0.00 ج.م</span></div>
                <div style="display:flex; gap:15px; margin: 5px 0;">
                    <label style="font-size:12px; font-weight:700; cursor:pointer;"><input type="checkbox" id="taxCheck" onchange="updateUI()"> ضريبة 14%</label>
                    <label style="font-size:12px; font-weight:700; cursor:pointer;"><input type="checkbox" id="printCheck" checked> طباعة</label>
                </div>
                <div class="pay-methods">
                    <div class="method-btn active" id="btnCash" onclick="setMethod('cash')">💵 نقدي</div>
                    <div class="method-btn" id="btnVisa" onclick="setMethod('visa')">💳 فيزا</div>
                </div>
                <div class="total-row"><span>الإجمالي</span> <span id="totalDisplay">0.00 ج.م</span></div>
                <button class="btn-pay" onclick="checkout()">تأكيد العملية ✅</button>
            </div>
        </div>
    </div>

    <script>
        let cart = [];
        let currentMethod = 'cash';

        // نظام الثيم
        function toggleThemePanel(e) { e.stopPropagation(); const p = document.getElementById('themePanel'); p.style.display = p.style.display === 'block' ? 'none' : 'block'; }
        function changeTheme(color) {
            document.documentElement.style.setProperty('--primary', color);
            localStorage.setItem('zainab_theme_p_color', color);
            document.getElementById('themePanel').style.display = 'none';
        }
        window.onclick = () => document.getElementById('themePanel').style.display = 'none';

        // تحميل الثيم المحفوظ
        const savedColor = localStorage.getItem('zainab_theme_p_color');
        if (savedColor) document.documentElement.style.setProperty('--primary', savedColor);

        // وظائف السلة
        function addToCart(item) {
            const found = cart.find(i => i.id === item.id);
            if (found) { found.qty++; } else { cart.push({...item, qty: 1}); }
            updateUI();
        }

        function updateUI() {
            const list = document.getElementById('cartItems');
            let subtotal = 0;
            list.innerHTML = cart.map(item => {
                subtotal += item.price * item.qty;
                return `<div class="cart-item">
                    <div><strong>${item.name}</strong> <span class="qty-badge">x${item.qty}</span></div>
                    <div style="font-weight:900;">${(item.price * item.qty).toFixed(2)}</div>
                </div>`;
            }).join('');
            const tax = document.getElementById('taxCheck').checked ? (subtotal * 0.14) : 0;
            document.getElementById('subtotalDisplay').innerText = subtotal.toFixed(2) + " ج.م";
            document.getElementById('totalDisplay').innerText = (subtotal + tax).toFixed(2) + " ج.م";
        }

        function setMethod(m) {
            currentMethod = m;
            document.getElementById('btnCash').classList.toggle('active', m === 'cash');
            document.getElementById('btnVisa').classList.toggle('active', m === 'visa');
        }

        function filterMenu(id, btn) {
            document.querySelectorAll('.p-node').forEach(i => i.style.display = (id === 'all' || i.dataset.cat == id) ? 'block' : 'none');
            document.querySelectorAll('.cat-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }

        function checkout() {
            if(cart.length === 0) return alert("السلة فارغة!");
            const items = cart.map(item => ({
                id: item.id,
                name: item.name,
                qty: item.qty,
                price: item.price
            }));
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            const tax = document.getElementById('taxCheck').checked ? (subtotal * 0.14) : 0;
            const total = subtotal + tax;

            fetch('save_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    cart: items,
                    total: total,
                    subtotal: subtotal,
                    tax: tax,
                    payment_method: currentMethod
                })
            })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    if (document.getElementById('printCheck').checked) {
                        window.open('print_order.php?id=' + res.order_id, '_blank', 'width=400,height=600');
                    }
                    alert("تم حفظ الفاتورة بنجاح ✅");
                    cart = [];
                    updateUI();
                } else {
                    alert("خطأ في حفظ الفاتورة");
                }
            })
            .catch(err => {
                console.error("Checkout error:", err);
                alert("حدث خطأ في الاتصال");
            });
        }
    </script>
</body>
</html>