<?php
require_once LIB_DIR . '/cart.php';
require_once LIB_DIR . '/auth.php';

if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = BASE_URL . 'cart';
    header('Location: ' . BASE_URL . 'user/login');
    exit;
}

cart_clear();
$_SESSION['cart_msg'] = 'Đã xóa toàn bộ giỏ hàng.';
header('Location: ' . BASE_URL . 'cart');
exit;
