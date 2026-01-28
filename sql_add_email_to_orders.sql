-- Thêm cột email cho đơn hàng (để admin/invoice hiển thị đúng)
-- Chạy 1 lần trong phpMyAdmin / MySQL client

ALTER TABLE haithanh_orders
  ADD COLUMN email VARCHAR(100) NULL AFTER phone;

-- (Tùy chọn) tự điền email cho các đơn đã có dựa theo user_id
UPDATE haithanh_orders o
JOIN haithanh_users u ON u.user_id = o.user_id
SET o.email = u.email
WHERE (o.email IS NULL OR o.email = '');
