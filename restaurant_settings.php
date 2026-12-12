CREATE TABLE IF NOT EXISTS `restaurant_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `res_name` varchar(255) NOT NULL,
  `store_code` varchar(50) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `header_note` text DEFAULT NULL,
  `footer_note` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- إضافة السجل رقم 1 ليكون جاهزاً للتعديل فوراً
INSERT INTO `restaurant_settings` (`id`, `res_name`, `store_code`) 
VALUES (1, 'مطعم زينب', 'WH-01');