<?php

require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();
require_once LIB_DIR . '/database/model-product.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'admin/product');
    exit;
}

$productModel = new ProductModel();

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;

$data = [
    'product_name' => trim((string)($_POST['product_name'] ?? '')),
    'alias'        => trim((string)($_POST['alias'] ?? '')),
    'cat_id'       => (int)($_POST['cat_id'] ?? 0),
    'brand_id'     => (int)($_POST['brand_id'] ?? 0),
    'detail'       => (string)($_POST['detail'] ?? ''),
    'price'        => (float)($_POST['price'] ?? 0),
    'sale_price'   => (isset($_POST['sale_price']) && $_POST['sale_price'] !== '') ? (float)$_POST['sale_price'] : null,
    'tag'          => trim((string)($_POST['tag'] ?? '')),
    'status'       => (int)($_POST['status'] ?? 1),
];

if (array_key_exists('launch_date', $_POST)) {
    $ld = trim((string)$_POST['launch_date']);
    if ($ld === '') {
        unset($data['launch_date']); 
    } else {
        $data['launch_date'] = str_replace('T', ' ', $ld) . ':00';
    }
} else {
    unset($data['launch_date']);
}

// Upload images to /uploads/images (public URL: PATH_TO_IMAGES)
$uploadDir = rtrim(UPLOAD_DIR, '/\\') . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR;
if (!is_dir($uploadDir)) {
    @mkdir($uploadDir, 0777, true);
}

$old_image = trim((string)($_POST['old_image'] ?? ''));

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $tmp  = $_FILES['image']['tmp_name'];
    $name = basename((string)$_FILES['image']['name']);
    $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (in_array($ext, $allowed, true)) {
        $safeName = 'hinhsp_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
        if (move_uploaded_file($tmp, $uploadDir . $safeName)) {
            $data['image'] = $safeName; // store filename only
        }
    }
}

if (!isset($data['image']) && $product_id > 0 && $old_image !== '') {
    $data['image'] = $old_image;
}

if ($data['product_name'] === '' || $data['alias'] === '' || $data['cat_id'] <= 0 || $data['brand_id'] <= 0 || $data['price'] <= 0) {
    $_SESSION['msg'] = 'Thiếu dữ liệu bắt buộc (Tên/Alias/Cat/Brand/Giá).';
    $_SESSION['msg-type'] = 'danger';
    header('Location: ' . BASE_URL . 'admin/product/' . ($product_id > 0 ? ('edit?product_id=' . $product_id) : 'add'));
    exit;
}

$ok = false;
if ($product_id > 0) {
    $ok = $productModel->update($product_id, $data);
    $_SESSION['msg'] = $ok ? 'Cập nhật sản phẩm thành công' : 'Cập nhật sản phẩm thất bại';
} else {
    $ok = $productModel->create($data);
    $_SESSION['msg'] = $ok ? 'Thêm sản phẩm thành công' : 'Thêm sản phẩm thất bại';
}

$_SESSION['msg-type'] = $ok ? 'success' : 'danger';
header('Location: ' . BASE_URL . 'admin/product');
exit;
