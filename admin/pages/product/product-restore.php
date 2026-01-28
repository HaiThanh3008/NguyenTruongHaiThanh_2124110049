<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();
require_once LIB_DIR . '/database/model-product.php';

$productModel = new ProductModel();

$id = $_GET['product_id'] ?? 0;
$id = (int)$id;

if ($productModel->restoreFromTrash($id)) {
    $_SESSION['msg'] = "Restore Success";
    $_SESSION['msg-type'] = "success";
    header("Location: " . BASE_URL . "admin/product/trash");
    exit;
} else {
    $_SESSION['msg'] = "Restore Fail";
    $_SESSION['msg-type'] = "danger";
    header("Location: " . BASE_URL . "admin/product/trash");
    exit;
}
