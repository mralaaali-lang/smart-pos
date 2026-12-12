<?php
include 'db.php'; 
if (isset($_SESSION['user_id'])) {
    header("Location: " . ($_SESSION['role'] == 'admin' ? "admin.php" : "pos.php"));
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول | <?php echo $system_name; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #e17055; --primary-dark: #d63031; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: 'Cairo', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #2d3436 0%, #636e72 50%, #2d3436 100%);
            position: relative; overflow: hidden; }
        body::before { content: ''; position: absolute; width: 500px; height: 500px; background: radial-gradient(circle, rgba(225,112,85,0.15), transparent 70%); top: -150px; left: -100px; }
        body::after { content: ''; position: absolute; width: 400px; height: 400px; background: radial-gradient(circle, rgba(214,48,49,0.1), transparent 70%); bottom: -100px; right: -50px; }
        .bg-pattern { position: absolute; inset: 0; background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); opacity: 0.5; }
        .login-card { position: relative; background: rgba(255, 255, 255, 0.98); padding: 45px 40px 35px; border-radius: 20px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.5); width: 100%; max-width: 400px; text-align: center;
            animation: fadeUp 0.6s ease-out; border: 1px solid rgba(255,255,255,0.1); }
        @keyframes fadeUp { from { opacity:0; transform: translateY(30px); } to { opacity:1; transform: translateY(0); } }
        .login-logo { width: 85px; height: 85px; object-fit: contain; margin-bottom: 8px; border-radius: 50%;
            padding: 15px; background: linear-gradient(135deg, #e17055, #d63031);
            box-shadow: 0 8px 30px rgba(225,112,85,0.4); }
        .login-card h1 { font-size: 20px; color: #2d3436; margin: 5px 0 5px; font-weight: 800; }
        .login-card .subtitle { font-size: 13px; color: #b2bec3; margin-bottom: 25px; }
        .input-group { position: relative; margin-bottom: 14px; text-align: right; }
        .input-group input { width: 100%; padding: 13px 16px; border: 2px solid #dfe6e9; border-radius: 10px; font-family: 'Cairo';
            font-size: 14px; transition: 0.3s; background: #f8f9fa; outline: none; }
        .input-group input:focus { border-color: #e17055; background: #fff; box-shadow: 0 0 0 4px rgba(225,112,85,0.1); }
        .input-group input::placeholder { color: #b2bec3; }
        .login-btn { width: 100%; padding: 13px; background: linear-gradient(135deg, #e17055, #d63031);
            color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: 800; font-size: 15px;
            font-family: 'Cairo'; transition: 0.3s; margin-top: 8px; }
        .login-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(225,112,85,0.4); }
        .login-btn:active { transform: translateY(0); }
        .error-msg { color: #d63031; font-size: 13px; margin: 10px 0 0; display: none; background: #fff5f5;
            padding: 10px; border-radius: 8px; border: 1px solid #ffe3e3; }
        .footer-text { margin-top: 20px; font-size: 12px; color: #b2bec3; border-top: 1px solid #f0f0f0; padding-top: 15px; }
    </style>
</head>
<body>

<div class="bg-pattern"></div>
<div class="login-card">
    <img src="<?php echo $system_logo; ?>" alt="Logo" class="login-logo">
    <h1><?php echo $system_name; ?></h1>
    <div class="subtitle">نظام إدارة المطاعم والمقاهي</div>
    <div id="errorMessage" class="error-msg"></div>
    <form id="loginForm">
        <div class="input-group">
            <input type="text" id="username" placeholder="اسم المستخدم" required>
        </div>
        <div class="input-group">
            <input type="password" id="password" placeholder="كلمة المرور" required>
        </div>
        <button type="submit" class="login-btn">دخول</button>
    </form>
    <div class="footer-text">Smart POS v2.0 © 2026</div>
</div>
<script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const user = document.getElementById('username').value;
        const pass = document.getElementById('password').value;
        fetch('auth_handler.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `username=${encodeURIComponent(user)}&password=${encodeURIComponent(pass)}`
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) { window.location.href = data.redirect; }
            else { const err = document.getElementById('errorMessage'); err.style.display = 'block'; err.innerText = data.message; }
        });
    });
</script>
</body>
</html>