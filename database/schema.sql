-- Modern Gent POS System – Database Schema
-- Created  : 2026-01-27
-- Updated  : 2026-03-06
-- Charset  : utf8mb4 / utf8mb4_unicode_ci
-- Engine   : InnoDB

CREATE DATABASE IF NOT EXISTS modern_gent_pos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE modern_gent_pos;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";



-- 1. AUTHENTICATION & USER MANAGEMENT

-- Bảng tài khoản (Admin & Staff)
CREATE TABLE `users` (
  `user_id`             INT(11)          NOT NULL AUTO_INCREMENT,
  `username`            VARCHAR(50)      NOT NULL,
  `fullname`            VARCHAR(255)     NOT NULL,
  `email`               VARCHAR(255)     NOT NULL,
  `password`            VARCHAR(255)     NOT NULL,
  `role`                ENUM('admin','staff') NOT NULL DEFAULT 'staff',
  `status`              ENUM('active','inactive','locked') NOT NULL DEFAULT 'active',
  `is_active`           TINYINT(1)       DEFAULT 0   COMMENT 'Trạng thái kích hoạt qua email',
  `activation_token`    VARCHAR(255)     DEFAULT NULL,
  `token_expiry`        DATETIME         DEFAULT NULL,
  `must_change_password` TINYINT(1)      DEFAULT 1   COMMENT 'Bắt buộc đổi mật khẩu sau lần đăng nhập đầu (trừ admin)',
  `profile_picture`     VARCHAR(255)     DEFAULT 'default-avatar.png',
  `created_at`          TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email`    (`email`),
  KEY `idx_username` (`username`),
  KEY `idx_email`    (`email`),
  KEY `idx_role`     (`role`),
  KEY `idx_status`   (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Token đặt lại mật khẩu
CREATE TABLE `password_reset_tokens` (
  `id`          INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11)      NOT NULL,
  `token`       VARCHAR(255) NOT NULL,
  `expiry_time` DATETIME     NOT NULL,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`id`),
  KEY `user_id`   (`user_id`),
  KEY `idx_token` (`token`),
  CONSTRAINT `password_reset_tokens_ibfk_1`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- 2. PRODUCT MANAGEMENT


-- Danh mục sản phẩm
CREATE TABLE `categories` (
  `category_id`   INT(11)      NOT NULL AUTO_INCREMENT,
  `category_name` VARCHAR(100) NOT NULL,
  `description`   TEXT         DEFAULT NULL,
  `created_by`    INT(11)      NOT NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`category_id`),
  KEY `created_by`        (`created_by`),
  KEY `idx_category_name` (`category_name`),
  CONSTRAINT `categories_ibfk_1`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Sản phẩm
CREATE TABLE `products` (
  `product_id`     INT(11)       NOT NULL AUTO_INCREMENT,
  `barcode`        VARCHAR(50)   NOT NULL,
  `product_name`   VARCHAR(255)  NOT NULL,
  `category_id`    INT(11)       NOT NULL,
  `cost_price`     DECIMAL(10,2) NOT NULL    COMMENT 'Giá nhập – chỉ Admin xem',
  `selling_price`  DECIMAL(10,2) NOT NULL    COMMENT 'Giá bán',
  `material`       VARCHAR(100)  DEFAULT NULL,
  `image`          VARCHAR(255)  DEFAULT 'default-product.png',
  `stock_quantity` INT(11)       DEFAULT 0,
  `is_active`      TINYINT(1)    DEFAULT 1   COMMENT 'Soft delete: 0 = đã xóa',
  `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`product_id`),
  UNIQUE KEY `barcode`       (`barcode`),
  KEY `idx_barcode`      (`barcode`),
  KEY `idx_product_name` (`product_name`),
  KEY `idx_category`     (`category_id`),
  KEY `idx_active`       (`is_active`),
  CONSTRAINT `products_ibfk_1`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- 3. CUSTOMER MANAGEMENT


-- Khách hàng
CREATE TABLE `customers` (
  `customer_id`      INT(11)       NOT NULL AUTO_INCREMENT,
  `phone`            VARCHAR(15)   NOT NULL,
  `fullname`         VARCHAR(255)  NOT NULL,
  `address`          TEXT          DEFAULT NULL,
  `total_spent`      DECIMAL(12,2) DEFAULT 0.00,
  `membership_level` ENUM('bronze','silver','gold','platinum') DEFAULT 'bronze',
  `created_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`customer_id`),
  UNIQUE KEY `phone`     (`phone`),
  KEY `idx_phone`    (`phone`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- 4. ORDERS & TRANSACTIONS


-- Đơn hàng (Hóa đơn)
CREATE TABLE `orders` (
  `order_id`       INT(11)       NOT NULL AUTO_INCREMENT,
  `order_number`   VARCHAR(20)   NOT NULL,
  `customer_id`    INT(11)       DEFAULT NULL,
  `staff_id`       INT(11)       NOT NULL,
  `subtotal`       DECIMAL(12,2) NOT NULL,
  `discount`       DECIMAL(12,2) DEFAULT 0.00,
  `total_amount`   DECIMAL(12,2) NOT NULL,
  `amount_paid`    DECIMAL(12,2) NOT NULL,
  `change_amount`  DECIMAL(12,2) NOT NULL,
  `payment_method` ENUM('cash','card','transfer') DEFAULT 'cash',
  `order_date`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`order_id`),
  UNIQUE KEY `order_number`     (`order_number`),
  KEY `idx_order_number`    (`order_number`),
  KEY `idx_order_date`      (`order_date`),
  KEY `idx_staff`           (`staff_id`),
  KEY `idx_customer`        (`customer_id`),
  CONSTRAINT `orders_ibfk_1`
    FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE SET NULL,
  CONSTRAINT `orders_ibfk_2`
    FOREIGN KEY (`staff_id`)    REFERENCES `users`     (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Chi tiết đơn hàng
CREATE TABLE `order_items` (
  `item_id`       INT(11)       NOT NULL AUTO_INCREMENT,
  `order_id`      INT(11)       NOT NULL,
  `product_id`    INT(11)       NOT NULL,
  `product_name`  VARCHAR(255)  NOT NULL    COMMENT 'Snapshot tên sản phẩm tại thời điểm bán',
  `cost_price`    DECIMAL(10,2) NOT NULL    COMMENT 'Snapshot giá vốn để tính lợi nhuận',
  `selling_price` DECIMAL(10,2) NOT NULL    COMMENT 'Snapshot giá bán tại thời điểm bán',
  `quantity`      INT(11)       NOT NULL,
  `subtotal`      DECIMAL(12,2) NOT NULL,

  PRIMARY KEY (`item_id`),
  KEY `idx_order`   (`order_id`),
  KEY `idx_product` (`product_id`),
  CONSTRAINT `order_items_ibfk_1`
    FOREIGN KEY (`order_id`)   REFERENCES `orders`   (`order_id`)   ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- 5. AUDIT LOGS


-- Nhật ký hoạt động (bảo mật & kiểm tra)
CREATE TABLE `activity_logs` (
  `log_id`      INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11)      DEFAULT NULL,
  `action`      VARCHAR(100) NOT NULL,
  `module`      VARCHAR(50)  DEFAULT NULL,
  `description` TEXT         DEFAULT NULL,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (`log_id`),
  KEY `idx_user`       (`user_id`),
  KEY `idx_action`     (`action`),
  KEY `idx_module`     (`module`),
  KEY `idx_created_at` (`created_at`),
  CONSTRAINT `activity_logs_ibfk_1`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
