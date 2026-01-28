<?php
require_once LIB_DIR . '/cart.php';
require_once LIB_DIR . '/auth.php';

if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = BASE_URL . 'cart';
    header('Location: ' . BASE_URL . 'user/login');
    exit;
}

// qty[product_id] = number
$qtyMap = $_POST['qty'] ?? [];
if (is_array($qtyMap)) {
    foreach ($qtyMap as $pid => $qty) {
        cart_update_qty((int)$pid, (int)$qty);
    }
}

$_SESSION['cart_msg'] = 'Đã cập nhật giỏ hàng.';
header('Location: ' . BASE_URL . 'cart');
exit;
