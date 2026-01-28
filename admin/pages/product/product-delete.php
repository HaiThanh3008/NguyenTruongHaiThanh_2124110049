<?php
$tittle="Delete Product";
ob_start();
?>
<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();
require_once LIB_DIR . '/database/model-product.php'; // <-- đúng tên file

$productModel = new ProductModel();

$id = $_GET['product_id'] ?? 0;

if ($productModel->moveToTrash($id)) {
    $_SESSION['msg'] = 'Delete Success';
    $_SESSION['msg-type'] = 'success';
    header('Location: ' . BASE_URL . 'admin/product');
    exit;
} else {
    $_SESSION['msg'] = 'Delete Fail';
    $_SESSION['msg-type'] = 'danger';
    header('Location: ' . BASE_URL . 'admin/product');
    exit;
}
?>
<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR.'layout1.php';
?>