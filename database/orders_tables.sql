-- Orders tables (A): haithanh_orders + haithanh_order_items
-- Import this file into your database if you don't already have these tables.

CREATE TABLE IF NOT EXISTS `haithanh_orders` (
  `order_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NULL,
  `phone` VARCHAR(30) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `note` TEXT NULL,

  `shipping_method` VARCHAR(50) NOT NULL DEFAULT 'standard',
  `shipping_fee` BIGINT NOT NULL DEFAULT 0,

  `payment_method` VARCHAR(50) NOT NULL DEFAULT 'cod',
  `payment_status` VARCHAR(30) NOT NULL DEFAULT 'unpaid',

  `status` VARCHAR(30) NOT NULL DEFAULT 'pending',

  `subtotal` BIGINT NOT NULL DEFAULT 0,
  `total` BIGINT NOT NULL DEFAULT 0,

  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

  PRIMARY KEY (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `haithanh_order_items` (
  `order_item_id` INT NOT NULL AUTO_INCREMENT,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `product_name` VARCHAR(150) NOT NULL,
  `price` BIGINT NOT NULL,
  `quantity` INT NOT NULL,
  `line_total` BIGINT NOT NULL,

  PRIMARY KEY (`order_item_id`),
  KEY `idx_order_id` (`order_id`),
  CONSTRAINT `fk_order_items_order`
    FOREIGN KEY (`order_id`) REFERENCES `haithanh_orders` (`order_id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
