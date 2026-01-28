<?php
// lib/cart.php
// Database-based cart utilities (per-user cart).

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once LIB_DIR . '/auth.php';
require_once LIB_DIR . '/database/db.php';
require_once LIB_DIR . '/database/model-product.php';

/**
 * Cart item array structure (compatible with previous UI):
 * [
 *   product_id => [
 *     'product_id' => int,
 *     'name' => string,
 *     'alias' => string,
 *     'image' => string|null,
 *     'price' => float, // unit_price stored in cart_items (VNĐ)
 *     'qty'   => int
 *   ],
 * ]
 */

function cart_user_id(): int
{
    $u = current_user();
    return $u ? (int)($u['user_id'] ?? 0) : 0;
}

function cart_db(): mysqli
{
    static $conn = null;
    if ($conn instanceof mysqli) return $conn;
    $db = new Database();
    $conn = $db->getConnection();
    return $conn;
}

function cart_get_or_create_cart_id(int $user_id): int
{
    $conn = cart_db();

    // Find existing cart
    $sql = "SELECT cart_id FROM haithanh_carts WHERE user_id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $stmt->close();
            return (int)$row['cart_id'];
        }
        $stmt->close();
    }

    // Create new cart
    $sql = "INSERT INTO haithanh_carts (user_id) VALUES (?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        // If something is wrong, fail gracefully
        return 0;
    }
    $stmt->bind_param('i', $user_id);
    $ok = $stmt->execute();
    $newId = $ok ? (int)$stmt->insert_id : 0;
    $stmt->close();
    return $newId;
}

function cart_effective_price(array $p): float
{
    $price = !empty($p['sale_price']) ? (float)$p['sale_price'] : (float)($p['price'] ?? 0);

    // If your DB still stores "triệu" then normalize to VNĐ.
    if ($price > 0 && $price < 10000000) {
        $price *= 1000000;
    }

    return $price;
}

function cart_get(): array
{
    $user_id = cart_user_id();
    if ($user_id <= 0) return [];

    $cart_id = cart_get_or_create_cart_id($user_id);
    if ($cart_id <= 0) return [];

    $conn = cart_db();
    $sql = "
        SELECT
            ci.product_id,
            ci.quantity,
            ci.unit_price,
            p.product_name,
            p.alias,
            p.image
        FROM haithanh_cart_items ci
        INNER JOIN haithanh_products p ON p.product_id = ci.product_id
        WHERE ci.cart_id = ?
        ORDER BY ci.updated_at DESC
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) return [];
    $stmt->bind_param('i', $cart_id);
    $stmt->execute();
    $res = $stmt->get_result();

    $cart = [];
    while ($row = $res->fetch_assoc()) {
        $pid = (int)$row['product_id'];
        $cart[$pid] = [
            'product_id' => $pid,
            'name'       => (string)($row['product_name'] ?? ''),
            'alias'      => (string)($row['alias'] ?? ''),
            'image'      => $row['image'] ?? null,
            'price'      => (float)($row['unit_price'] ?? 0),
            'qty'        => (int)($row['quantity'] ?? 0),
        ];
    }
    $stmt->close();
    return $cart;
}

function cart_count_items(): int
{
    $user_id = cart_user_id();
    if ($user_id <= 0) return 0;

    $cart_id = cart_get_or_create_cart_id($user_id);
    if ($cart_id <= 0) return 0;

    $conn = cart_db();
    $sql = "SELECT COALESCE(SUM(quantity), 0) AS c FROM haithanh_cart_items WHERE cart_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) return 0;
    $stmt->bind_param('i', $cart_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();
    return (int)($row['c'] ?? 0);
}

function cart_add(int $product_id, int $qty = 1): bool
{
    $user_id = cart_user_id();
    if ($user_id <= 0) return false;

    $qty = max(1, $qty);
    $cart_id = cart_get_or_create_cart_id($user_id);
    if ($cart_id <= 0) return false;

    $pm = new ProductModel();
    $p = $pm->getById($product_id);
    if (!$p) return false;

    $unit_price = cart_effective_price($p);
    if ($unit_price <= 0) return false;

    $conn = cart_db();
    $sql = "
        INSERT INTO haithanh_cart_items (cart_id, product_id, quantity, unit_price)
        VALUES (?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            quantity = quantity + VALUES(quantity),
            unit_price = VALUES(unit_price),
            updated_at = CURRENT_TIMESTAMP
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) return false;
    $stmt->bind_param('iiid', $cart_id, $product_id, $qty, $unit_price);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

function cart_remove(int $product_id): void
{
    $user_id = cart_user_id();
    if ($user_id <= 0) return;
    $cart_id = cart_get_or_create_cart_id($user_id);
    if ($cart_id <= 0) return;

    $conn = cart_db();
    $sql = "DELETE FROM haithanh_cart_items WHERE cart_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) return;
    $stmt->bind_param('ii', $cart_id, $product_id);
    $stmt->execute();
    $stmt->close();
}

function cart_update_qty(int $product_id, int $qty): void
{
    $user_id = cart_user_id();
    if ($user_id <= 0) return;
    $cart_id = cart_get_or_create_cart_id($user_id);
    if ($cart_id <= 0) return;

    $conn = cart_db();

    if ($qty <= 0) {
        $sql = "DELETE FROM haithanh_cart_items WHERE cart_id = ? AND product_id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) return;
        $stmt->bind_param('ii', $cart_id, $product_id);
        $stmt->execute();
        $stmt->close();
        return;
    }

    $sql = "UPDATE haithanh_cart_items SET quantity = ?, updated_at = CURRENT_TIMESTAMP WHERE cart_id = ? AND product_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) return;
    $stmt->bind_param('iii', $qty, $cart_id, $product_id);
    $stmt->execute();
    $stmt->close();
}

function cart_clear(): void
{
    $user_id = cart_user_id();
    if ($user_id <= 0) return;
    $cart_id = cart_get_or_create_cart_id($user_id);
    if ($cart_id <= 0) return;

    $conn = cart_db();
    $sql = "DELETE FROM haithanh_cart_items WHERE cart_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) return;
    $stmt->bind_param('i', $cart_id);
    $stmt->execute();
    $stmt->close();
}

function cart_totals(): array
{
    $user_id = cart_user_id();
    if ($user_id <= 0) {
        return ['subtotal' => 0.0, 'total' => 0.0];
    }
    $cart_id = cart_get_or_create_cart_id($user_id);
    if ($cart_id <= 0) {
        return ['subtotal' => 0.0, 'total' => 0.0];
    }

    $conn = cart_db();
    $sql = "SELECT COALESCE(SUM(quantity * unit_price), 0) AS s FROM haithanh_cart_items WHERE cart_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return ['subtotal' => 0.0, 'total' => 0.0];
    }
    $stmt->bind_param('i', $cart_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res->fetch_assoc();
    $stmt->close();

    $subtotal = (float)($row['s'] ?? 0);
    return [
        'subtotal' => $subtotal,
        'total'    => $subtotal, // chưa tính ship/thuế
    ];
}
