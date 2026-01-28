<?php
require_once LIB_DIR . '/cart.php';
require_once LIB_DIR . '/auth.php';

if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = BASE_URL . 'cart';
    header('Location: ' . BASE_URL . 'user/login');
    exit;
}

$product_id = (int)($_GET['product_id'] ?? 0);
if ($product_id > 0) {
    cart_remove($product_id);
    $_SESSION['cart_msg'] = 'Đã xóa sản phẩm khỏi giỏ hàng.';
}

header('Location: ' . BASE_URL . 'cart');
exit;
