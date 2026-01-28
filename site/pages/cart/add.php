<?php
require_once LIB_DIR . '/cart.php';
require_once LIB_DIR . '/auth.php';

// Bắt buộc đăng nhập mới được thêm vào giỏ.
if (!is_logged_in()) {
    // Sau khi login quay lại trang trước đó.
    $back = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . 'product');
    $_SESSION['redirect_after_login'] = $back;
    header('Location: ' . BASE_URL . 'user/login');
    exit;
}

// Accept POST (preferred) or GET fallback.
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : (int)($_GET['product_id'] ?? 0);
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : (int)($_GET['qty'] ?? 1);

if ($product_id <= 0) {
    header('Location: ' . BASE_URL . 'product');
    exit;
}


$ok = cart_add($product_id, $qty);
$_SESSION['cart_msg'] = $ok ? 'Đã thêm vào giỏ hàng.' : 'Không thể thêm sản phẩm (không tồn tại hoặc lỗi hệ thống).';

// Redirect back
$back = $_SERVER['HTTP_REFERER'] ?? (BASE_URL . 'cart');
header('Location: ' . $back);
exit;
