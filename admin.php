<?php
include 'db.php'; 
require_once 'auth_guard.php';
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'manager'])) {
    header("Location: index.php");
    exit();
}

// إحصائيات لوحة القيادة
$items_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM items"))['total'] ?? 0;
$cats_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM categories"))['total'] ?? 0;
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM items WHERE stock_quantity <= 5"))['total'] ?? 0;
$today_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE DATE(created_at) = CURDATE()"))['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
    <title><?php echo $system_name; ?> - لوحة الإدارة</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="csrf.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <style>
        :root { --primary: #6c5ce7; --primary-light: #a29bfe; --primary-dark: #4a3cb5; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Cairo', sans-serif; background: #f4f6fb; margin: 0; overflow: hidden; }
        .header { height: 68px; background: linear-gradient(135deg, var(--primary-light, #667eea), var(--primary-dark, #764ba2)) !important; color: white; display: flex; align-items: center; justify-content: space-between; padding: 0 25px; box-shadow: 0 4px 20px rgba(102,126,234,0.3); position: relative; z-index: 1100; }
        .header-logo { display: flex; align-items: center; gap: 12px; }
        .header-logo img { width: 38px; height: 38px; border-radius: 10px; padding: 4px; background: rgba(255,255,255,0.2); }
        .header-logo h3 { margin: 0; font-size: 18px; font-weight: 800; }
        .admin-container { display: flex; height: calc(100vh - 68px); }
        .sidebar { width: 280px; background: #ffffff; border-left: 1px solid #e5e7eb; display: flex; flex-direction: column; transition: 0.3s; z-index: 1050; }
        .sidebar-logo-section { padding: 25px; text-align: center; border-bottom: 1px solid #f3f4f6; background: linear-gradient(135deg, #f8f9ff, #fff); }
        .sidebar-logo-section img { width: 65px; height: 65px; border-radius: 16px; margin-bottom: 8px; padding: 8px; background: linear-gradient(135deg, #667eea, #764ba2); box-shadow: 0 8px 20px rgba(102,126,234,0.25); }
        .sidebar-logo-section h3 { font-size: 15px; color: #2d3436; font-weight: 800; margin: 0; }
        .sidebar-menu { flex: 1; overflow-y: auto; padding: 15px; }
        .sidebar-item { padding: 12px 18px; cursor: pointer; display: flex; align-items: center; gap: 12px; color: #4b5563; font-weight: 600; border-radius: 12px; transition: 0.3s ease; margin-bottom: 5px; }
        .sidebar-item:hover { background: #f0f0ff; transform: translateX(-5px); color: var(--primary); }
        .sidebar-item.active { background: linear-gradient(135deg, var(--primary-light, #667eea), var(--primary-dark, #764ba2)) !important; color: white !important; box-shadow: 0 4px 15px rgba(102,126,234,0.3); }
        .group-title { padding: 15px 18px 8px; font-size: 11px; color: #9ca3af; text-transform: uppercase; cursor: pointer; font-weight: 800; letter-spacing: 0.5px; }
        .group-content { display: none; padding-right: 15px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .stat-card { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.04); transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); cursor: pointer; border-bottom: 5px solid #eee; }
        .stat-card:hover { transform: translateY(-12px); border-bottom-color: var(--primary); box-shadow: 0 15px 30px rgba(0,0,0,0.1); }
        .stat-card h3 { margin: 0; font-size: 14px; color: #6b7280; font-weight: 600; }
        .stat-card h1 { margin: 15px 0 0; font-size: 36px; color: var(--primary); font-weight: 800; }
        #themePanel { display: none; position: absolute; top: 60px; left: 25px; background: white; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); padding: 12px; z-index: 2000; border: 1px solid #eee; }
        .color-opt { padding: 10px 15px; cursor: pointer; display: flex; align-items: center; gap: 12px; border-radius: 10px; font-weight: 700; color: #333; }
        .color-opt:hover { background: #f8fafc; }
        .menu-toggle { display: none; font-size: 26px; cursor: pointer; color: white; }
        .header-btn { background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2); color: white; padding: 8px 18px; border-radius: 10px; cursor: pointer; font-weight: 700; font-size: 13px; transition: 0.3s; font-family: 'Cairo'; }
        .header-btn:hover { background: rgba(255,255,255,0.25); }
        .logout-btn { background: rgba(255,255,255,0.15); color: white; padding: 8px 22px; border-radius: 10px; text-decoration: none; font-weight: 800; font-size: 13px; transition: 0.3s; border: 1px solid rgba(255,255,255,0.2); }
        .logout-btn:hover { background: #e74c3c; border-color: #e74c3c; }
        .low-stock-alert { background: #fff5f5; border-right: 4px solid #e74c3c; padding: 12px 20px; display: none; align-items: center; gap: 10px; font-size: 13px; font-weight: 600; color: #c0392b; }
        .low-stock-alert.show { display: flex; }
        @media (max-width: 768px) { .menu-toggle { display: block; } .sidebar { position: fixed; right: -280px; top: 68px; bottom: 0; } .sidebar.active { right: 0; box-shadow: -10px 0 30px rgba(0,0,0,0.15); } }
    </style>
</head>
<body>
<div class="header">
    <div class="header-logo">
        <div class="menu-toggle" onclick="toggleSidebar()">☰</div>
        <img src="<?php echo $system_logo; ?>" alt="Logo">
        <h3><?php echo $system_name; ?></h3>
    </div>
    <div style="display:flex; gap:12px; align-items:center;">
        <span style="font-size:13px; opacity:0.9;">👋 <?php echo $_SESSION['full_name'] ?? 'Admin'; ?></span>
        <a href="pos.php" class="header-btn" style="text-decoration:none;">🛒 شاشة البيع</a>
        <div style="position: relative;">
            <button class="header-btn" onclick="toggleThemePanel(event)">🎨 الثيم</button>
            <div id="themePanel">
                <div class="color-opt" onclick="updateTheme('#6c5ce7')"><i style="background:#6c5ce7; width:18px; height:18px; border-radius:50%;"></i> بنفسجي</div>
                <div class="color-opt" onclick="updateTheme('#0d6efd')"><i style="background:#0d6efd; width:18px; height:18px; border-radius:50%;"></i> أزرق</div>
                <div class="color-opt" onclick="updateTheme('#10b981')"><i style="background:#10b981; width:18px; height:18px; border-radius:50%;"></i> أخضر</div>
                <div class="color-opt" onclick="updateTheme('#f59e0b')"><i style="background:#f59e0b; width:18px; height:18px; border-radius:50%;"></i> برتقالي</div>
                <div class="color-opt" onclick="updateTheme('#ef4444')"><i style="background:#ef4444; width:18px; height:18px; border-radius:50%;"></i> أحمر</div>
            </div>
        </div>
        <a href="logout.php" class="logout-btn">🚪 خروج</a>
    </div>
</div>

<div class="low-stock-alert" id="lowStockAlert">
    <span>⚠️</span>
    <span id="lowStockMessage">تنبيه: يوجد أصناف منخفضة المخزون!</span>
    <a href="#" onclick="showTab('items'); return false;" style="color:#e74c3c; font-weight:800; margin-right:auto; text-decoration:underline;">عرض الأصناف</a>
    <span onclick="this.parentElement.classList.remove('show')" style="cursor:pointer; opacity:0.6; font-size:18px;">&times;</span>
</div>

<div class="admin-container">
    <div class="sidebar" id="sidebar">
        <div class="sidebar-logo-section">
            <img src="<?php echo $system_logo; ?>" alt="Logo">
            <h3><?php echo $system_name; ?></h3>
        </div>
        <div class="sidebar-menu">
            <div class="sidebar-item active" id="defaultBtn" onclick="showTab('dashboard', this)">📊 لوحة القيادة</div>
            <div class="group-title" onclick="toggleGroup('g_sales')">العمليات اليومية ▼</div>
            <div id="g_sales" class="group-content">
                <div class="sidebar-item" onclick="showTab('orders', this)">🍽️ فواتير المطعم</div>
                <div class="sidebar-item" onclick="showTab('purchase_inv', this)">🛒 فواتير المشتريات</div>
                <div class="sidebar-item" onclick="showTab('sales_returns', this)">↩ مرتجع المبيعات</div>
                <div class="sidebar-item" onclick="showTab('reports', this)">📈 التقارير</div>
            </div>
            <div class="group-title" onclick="toggleGroup('g_data')">إدارة البيانات ▼</div>
            <div id="g_data" class="group-content">
                <div class="sidebar-item" onclick="showTab('categories', this)">📂 الأقسام (أنواع الأصناف)</div>
                <div class="sidebar-item" onclick="showTab('items', this)">🍔 الأصناف</div>
                <div class="sidebar-item" onclick="showTab('suppliers', this)">🚚 الموردين</div>
            </div>
            <div class="group-title" onclick="toggleGroup('g_admin')">⚙️ الإعدادات ▼</div>
            <div id="g_admin" class="group-content">
                <div class="sidebar-item" onclick="showTab('manage_settings', this)">📦 إدارة الفروع</div>
                <div class="sidebar-item" onclick="showTab('user_management', this)">👥 المستخدمين</div>
            </div>
        </div>
    </div>
    <div class="admin-content" id="adminContent" style="flex:1; padding:35px; overflow-y:auto;">
        <div id="dashboardSection">
            <h2 style="margin-bottom: 30px; color: #111827; font-weight: 800;">مرحباً بك في لوحة التحكم</h2>
            <div class="stats-grid">
                <div class="stat-card" onclick="showTab('items')">
                    <h3>📦 إجمالي الأصناف</h3>
                    <h1><?php echo $items_count; ?></h1>
                </div>
                <div class="stat-card" onclick="showTab('orders')">
                    <h3>💳 طلبات اليوم</h3>
                    <h1><?php echo $today_orders; ?></h1>
                </div>
                <div class="stat-card" style="border-bottom-color: #ef4444;" onclick="showTab('items')">
                    <h3 style="color: #ef4444;">⚠️ نواقص المخزن</h3>
                    <h1 style="color: #ef4444;"><?php echo $low_stock; ?></h1>
                </div>
            </div>
        </div>
        <div id="tableArea"></div>
    </div>
</div>
<script src="app.js"></script>
<script>
const themeColorMap = {
    '#6c5ce7': { light: '#a29bfe', dark: '#4a3cb5' },
    '#0d6efd': { light: '#6ea8fe', dark: '#084298' },
    '#10b981': { light: '#34d399', dark: '#047857' },
    '#f59e0b': { light: '#fbbf24', dark: '#b45309' },
    '#ef4444': { light: '#f87171', dark: '#b91c1c' }
};
function toggleThemePanel(e) { e.stopPropagation(); let panel = document.getElementById("themePanel"); panel.style.display = (panel.style.display === "block") ? "none" : "block"; }
function updateTheme(color) {
    const t = themeColorMap[color] || { light: color, dark: color };
    document.documentElement.style.setProperty('--primary', color);
    document.documentElement.style.setProperty('--primary-light', t.light);
    document.documentElement.style.setProperty('--primary-dark', t.dark);
    localStorage.setItem('theme_color', JSON.stringify({ primary: color, light: t.light, dark: t.dark }));
}
window.addEventListener("DOMContentLoaded", () => {
    let saved = localStorage.getItem("theme_color");
    if (saved) {
        try { const t = JSON.parse(saved); document.documentElement.style.setProperty('--primary', t.primary); document.documentElement.style.setProperty('--primary-light', t.light); document.documentElement.style.setProperty('--primary-dark', t.dark); } catch(e) {}
    }
});
window.addEventListener("click", () => { document.getElementById("themePanel").style.display = "none"; });
</script>
</body>
</html>