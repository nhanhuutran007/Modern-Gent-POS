-- Modern Gent POS System – Seed Data
-- Dữ liệu mẫu để khởi tạo hệ thống
-- Updated : 2026-03-06


USE modern_gent_pos;

-- 1. USERS – Tài khoản hệ thống
-- Mật khẩu mặc định admin: "admin"


INSERT INTO `users`
  (`user_id`, `username`, `fullname`, `email`, `password`,
   `role`, `status`, `is_active`, `activation_token`, `token_expiry`,
   `must_change_password`, `profile_picture`, `created_at`, `updated_at`)
VALUES
  (1, 'admin', 'Administrator', 'admin@moderngent.com',
   '$2y$10$FPBCZq/30akl8t6ngagIAOwNd2XR8Ct.a59c3LaTOJKlCFD/Nn/EK',
   'admin', 'active', 1, NULL, NULL, 0,
   'avatar_1_1769921338.jpg', '2026-01-27 15:27:52', '2026-02-01 04:48:58');

-- 2. CATEGORIES – Danh mục sản phẩm


INSERT INTO `categories`
  (`category_id`, `category_name`, `description`, `created_by`, `created_at`, `updated_at`)
VALUES
  (1, 'Áo sơ mi',  'Áo sơ mi nam cao cấp',              1, '2026-01-27 15:27:52', '2026-01-27 15:27:52'),
  (2, 'Quần Âu',   'Quần âu công sở và dạo phố',         1, '2026-01-27 15:27:52', '2026-01-27 15:27:52'),
  (3, 'Blazer',    'Áo vest và blazer nam',               1, '2026-01-27 15:27:52', '2026-01-27 15:27:52'),
  (4, 'Phụ kiện',  'Cà vạt, thắt lưng, ví da',           1, '2026-01-27 15:27:52', '2026-01-27 15:27:52'),
  (5, 'Giày dép',  'Giày tây và giày thể thao cao cấp',  1, '2026-01-27 15:27:52', '2026-01-27 15:27:52');



-- 3. PRODUCTS – Sản phẩm


INSERT INTO `products`
  (`product_id`, `barcode`, `product_name`, `category_id`,
   `cost_price`, `selling_price`, `material`, `image`,
   `stock_quantity`, `is_active`, `created_at`, `updated_at`)
VALUES
  (1, '8934567890123', 'Áo sơ mi trắng Oxford', 1, 250000, 450000, 'Cotton 100%',      '6979db8c5d005_1769593740.jpg', 50,  1, '2026-01-27 15:27:52', '2026-02-27 02:13:33'),
  (2, '8934567890124', 'Áo sơ mi xanh navy',    1, 280000, 500000, 'Cotton Premium',   'default-product.png',          38,  1, '2026-01-27 15:27:52', '2026-03-05 08:55:50'),
  (3, '8934567890125', 'Quần âu đen slim fit',  2, 350000, 650000, 'Polyester blend',  'default-product.png',          15,  1, '2026-01-27 15:27:52', '2026-03-05 10:21:49'),
  (4, '8934567890126', 'Quần âu xám regular',   2, 320000, 600000, 'Wool blend',       'default-product.png',          29,  1, '2026-01-27 15:27:52', '2026-02-25 08:16:24'),
  (5, '8934567890127', 'Blazer xanh navy',       3, 800000,1500000, 'Wool 80%',         'default-product.png',          20,  1, '2026-01-27 15:27:52', '2026-01-27 15:27:52'),
  (6, '8934567890128', 'Cà vạt lụa đỏ',         4,  80000, 150000, 'Silk 100%',        'default-product.png',          100, 1, '2026-01-27 15:27:52', '2026-01-27 15:27:52'),
  (7, '8934567890129', 'Thắt lưng da bò',        4, 150000, 300000, 'Genuine Leather',  'default-product.png',          60,  1, '2026-01-27 15:27:52', '2026-01-27 15:27:52'),
  (8, '8934567890130', 'Giày tây da đen',        5, 600000,1200000, 'Leather',          'default-product.png',          12,  1, '2026-01-27 15:27:52', '2026-03-05 10:21:57');



-- 4. CUSTOMERS – Khách hàng


INSERT INTO `customers`
  (`customer_id`, `phone`, `fullname`, `address`,
   `total_spent`, `membership_level`, `created_at`, `updated_at`)
VALUES
  (1, '0901234567', 'Nguyễn Văn A',       '123 Lê Lợi, Q1, TP.HCM',  2400000,  'bronze', '2026-01-27 15:27:52', '2026-02-25 07:24:43'),
  (2, '0932868188', 'Trần Thanh Phong',   '',                          20495000, 'gold',   '2026-02-20 11:57:14', '2026-03-05 10:18:06');



-- 5. ORDERS – Đơn hàng

INSERT INTO `orders`
  (`order_id`, `order_number`, `customer_id`, `staff_id`,
   `subtotal`, `discount`, `total_amount`, `amount_paid`, `change_amount`,
   `payment_method`, `order_date`)
VALUES
  ( 1, 'MG202602208A0868',  NULL, 1,  1100000,      0,  1100000, 2000000,  900000, 'cash',     '2026-02-20 07:53:28'),
  ( 2, 'MG20260220BEB13F',  NULL, 1,   650000,      0,   650000, 1000000,  350000, 'cash',     '2026-02-20 07:54:19'),
  ( 3, 'MG202602207ABFC8',     1, 1,   650000,      0,   650000, 1000000,  350000, 'card',     '2026-02-20 11:20:55'),
  ( 4, 'MG2026022015FA25',     1, 1,   650000,      0,   650000, 1000000,  350000, 'card',     '2026-02-20 11:21:05'),
  ( 5, 'MG202602209AB6D6',     1, 1,   650000,      0,   650000, 1000000,  350000, 'card',     '2026-02-20 11:23:37'),
  ( 6, 'MG20260220A86C03',     2, 1, 16250000,      0, 16250000,16500000,  250000, 'card',     '2026-02-20 11:57:14'),
  ( 7, 'MG20260220592E6F',     2, 1,   600000, 100000,   500000,  500000,       0, 'transfer', '2026-02-20 12:23:17'),
  ( 8, 'MG20260225B97EC2',  NULL, 1,   600000,      0,   600000, 1000000,  400000, 'cash',     '2026-02-25 07:14:03'),
  ( 9, 'MG2026022549949F',     2, 1,   600000,      0,   600000, 1000000,  400000, 'cash',     '2026-02-25 07:15:16'),
  (10, 'MG20260225F13CA5',  NULL, 1,   600000,      0,   600000, 1000000,  400000, 'card',     '2026-02-25 07:22:23'),
  (11, 'MG20260225B097E2',     1, 1,   450000,      0,   450000, 1000000,  550000, 'card',     '2026-02-25 07:24:43'),
  (12, 'MG2026022564C426',     2, 1,   500000,  10000,   490000,  490000,       0, 'cash',     '2026-02-25 07:40:22'),
  (13, 'MG2026022589D0BF',     2, 2,  1200000,      0,  1200000, 1200000,       0, 'cash',     '2026-02-25 08:16:24'),
  (14, 'MG20260305D0F6A1',  NULL, 9,  1500000,  30000,  1470000, 1500000,   30000, 'transfer', '2026-03-05 08:54:53'),
  (15, 'MG202603056159D2',     2, 9,  1500000,  45000,  1455000, 1500000,   45000, 'card',     '2026-03-05 08:55:50');



-- 6. ORDER ITEMS – Chi tiết đơn hàng


INSERT INTO `order_items`
  (`item_id`, `order_id`, `product_id`, `product_name`,
   `cost_price`, `selling_price`, `quantity`, `subtotal`)
VALUES
  ( 1,  1, 1, 'Áo sơ mi trắng Oxford', 250000, 450000,  1,   450000),
  ( 2,  1, 3, 'Quần âu đen slim fit',  350000, 650000,  1,   650000),
  ( 3,  2, 3, 'Quần âu đen slim fit',  350000, 650000,  1,   650000),
  ( 4,  3, 3, 'Quần âu đen slim fit',  350000, 650000,  1,   650000),
  ( 5,  4, 3, 'Quần âu đen slim fit',  350000, 650000,  1,   650000),
  ( 6,  5, 3, 'Quần âu đen slim fit',  350000, 650000,  1,   650000),
  ( 7,  6, 3, 'Quần âu đen slim fit',  350000, 650000, 25, 16250000),
  ( 8,  7, 4, 'Quần âu xám regular',   320000, 600000,  1,   600000),
  ( 9,  8, 4, 'Quần âu xám regular',   320000, 600000,  1,   600000),
  (10,  9, 4, 'Quần âu xám regular',   320000, 600000,  1,   600000),
  (11, 10, 4, 'Quần âu xám regular',   320000, 600000,  1,   600000),
  (12, 11, 1, 'Áo sơ mi trắng Oxford', 250000, 450000,  1,   450000),
  (13, 12, 2, 'Áo sơ mi xanh navy',    280000, 500000,  1,   500000),
  (14, 13, 4, 'Quần âu xám regular',   320000, 600000,  2,  1200000),
  (15, 14, 2, 'Áo sơ mi xanh navy',    280000, 500000,  3,  1500000),
  (16, 15, 2, 'Áo sơ mi xanh navy',    280000, 500000,  3,  1500000);
