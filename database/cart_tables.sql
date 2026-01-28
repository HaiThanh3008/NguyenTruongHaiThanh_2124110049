-- Cart tables (per-user cart)
-- Run this once in your MySQL database.

CREATE TABLE IF NOT EXISTS haithanh_carts (
  cart_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_cart_user (user_id),
  CONSTRAINT fk_cart_user
    FOREIGN KEY (user_id) REFERENCES haithanh_users(user_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS haithanh_cart_items (
  cart_item_id INT AUTO_INCREMENT PRIMARY KEY,
  cart_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  unit_price DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_cart_product (cart_id, product_id),
  KEY idx_cart_id (cart_id),
  KEY idx_product_id (product_id),
  CONSTRAINT fk_cartitem_cart
    FOREIGN KEY (cart_id) REFERENCES haithanh_carts(cart_id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_cartitem_product
    FOREIGN KEY (product_id) REFERENCES haithanh_products(product_id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Optional: quick total per cart/user
CREATE OR REPLACE VIEW v_cart_total AS
SELECT
  c.user_id,
  c.cart_id,
  COALESCE(SUM(ci.quantity * ci.unit_price), 0) AS total_money
FROM haithanh_carts c
LEFT JOIN haithanh_cart_items ci ON ci.cart_id = c.cart_id
GROUP BY c.user_id, c.cart_id;
