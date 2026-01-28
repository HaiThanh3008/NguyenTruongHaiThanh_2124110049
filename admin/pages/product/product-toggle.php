<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();
require_once LIB_DIR . '/database/model-product.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
if ($id <= 0) {
    $_SESSION['msg'] = 'Invalid product ID.';
    $_SESSION['msg-type'] = 'danger';
    header('Location: ' . BASE_URL . 'admin/product');
    exit;
}

$productModel = new ProductModel();
$product = $productModel->getById($id);
if (!$product) {
    $_SESSION['msg'] = 'Product not found.';
    $_SESSION['msg-type'] = 'danger';
    header('Location: ' . BASE_URL . 'admin/product');
    exit;
}

$ok = $productModel->toggleStatus($id, (int)$product['status']);
if ($ok) {
    $_SESSION['msg'] = ((int)$product['status'] === 1) ? 'Product is now hidden on the website.' : 'Product is now visible on the website.';
    $_SESSION['msg-type'] = 'success';
} else {
    $_SESSION['msg'] = 'Could not update product status.';
    $_SESSION['msg-type'] = 'danger';
}

// Redirect back to list page (if provided)
$return = isset($_GET['return']) ? (string)$_GET['return'] : '';
$return = urldecode($return);

// Only allow redirects within this site
if ($return !== '') {
    // If it is a full URL, only allow if it starts with BASE_URL
    if (preg_match('~^https?://~i', $return)) {
        if (strpos($return, BASE_URL) === 0) {
            header('Location: ' . $return);
            exit;
        }
    } else {
        // Treat it as a path (REQUEST_URI usually starts with /)
        $returnPath = ltrim($return, '/');
        header('Location: ' . BASE_URL . $returnPath);
        exit;
    }
}

header('Location: ' . BASE_URL . 'admin/product');
exit;
