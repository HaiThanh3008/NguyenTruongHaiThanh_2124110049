<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();
require_once LIB_DIR . '/database/model-product.php';

$productModel = new ProductModel();

$id = $_GET['product_id'] ?? 0;
$id = (int)$id;

if ($id <= 0) {
    $_SESSION['msg'] = "Invalid product ID";
    $_SESSION['msg-type'] = "danger";
    header("Location: " . BASE_URL . "admin/product/trash");
    exit;
}

if ($productModel->remove($id)) {
    $_SESSION['msg'] = "Remove Success";
    $_SESSION['msg-type'] = "success";
} else {
    $_SESSION['msg'] = "Remove Fail";
    $_SESSION['msg-type'] = "danger";
}

header("Location: " . BASE_URL . "admin/product/trash");
exit;
