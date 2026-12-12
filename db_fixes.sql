-- =============================================
-- إصلاحات قاعدة البيانات لـ Smart POS
-- =============================================

-- 1. إضافة عمود address لجدول suppliers (كان مفقوداً)
ALTER TABLE `suppliers` ADD COLUMN IF NOT EXISTS `address` VARCHAR(255) DEFAULT NULL AFTER `phone`;

-- 2. إنشاء جدول sales_returns (مرتجعات المبيعات)
CREATE TABLE IF NOT EXISTS `sales_returns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `date` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. إنشاء جدول purchase_returns (مرتجعات المشتريات)
CREATE TABLE IF NOT EXISTS `purchase_returns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `invoice_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `date` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. حذف المستخدم الفارغ (username='' و full_name='')
DELETE FROM `users` WHERE `id` = 4 AND (`username` = '' OR `full_name` = '');

-- 5. تشفير باسورد admin (استبدل النص أدناه بـ hash حقيقي)
-- قم بتشغيل الأمر التالي بعد تنفيذ الإصلاحات:
-- UPDATE users SET password='$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE id=1 AND password='admin';
