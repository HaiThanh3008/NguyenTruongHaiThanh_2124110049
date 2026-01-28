<?php
$tittle = "Edit Product";
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();
require_once LIB_DIR . '/database/model-product.php';

$productModel = new ProductModel();

$id = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;
if ($id <= 0) {
    $_SESSION['msg'] = 'Invalid product ID';
    $_SESSION['msg-type'] = 'danger';
    header('Location: ' . BASE_URL . 'admin/product');
    exit;
}

$product = $productModel->getById($id);
if (!$product) {
    $_SESSION['msg'] = 'Không tìm thấy sản phẩm';
    $_SESSION['msg-type'] = 'danger';
    header('Location: ' . BASE_URL . 'admin/product');
    exit;
}

$launchLocal = '';
if (!empty($product['launch_date'])) {
    $launchLocal = str_replace(' ', 'T', substr((string)$product['launch_date'], 0, 16));
}

ob_start();
?>

<div class="container m-5">
    <h3 class="text-center">Chỉnh sửa sản phẩm #<?php echo (int)$product['product_id']; ?></h3>

    <form action="<?php echo BASE_URL . 'admin/product/save'; ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="product_id" value="<?php echo (int)$product['product_id']; ?>">
        <input type="hidden" name="old_image" value="<?php echo htmlspecialchars((string)($product['image'] ?? '')); ?>">

        <div class="form-group">
            <label>Tên sản phẩm</label>
            <input type="text" name="product_name" class="form-control" value="<?php echo htmlspecialchars((string)$product['product_name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Alias</label>
            <input type="text" name="alias" class="form-control" value="<?php echo htmlspecialchars((string)$product['alias']); ?>" required>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label>Danh mục (cat_id)</label>
                <input type="number" name="cat_id" class="form-control" value="<?php echo (int)$product['cat_id']; ?>" required>
            </div>

            <div class="form-group col-md-6">
                <label>Thương hiệu (brand_id)</label>
                <input type="number" name="brand_id" class="form-control" value="<?php echo (int)$product['brand_id']; ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>Mô tả chi tiết</label>
            <textarea name="detail" class="form-control" id="editor" rows="4"><?php echo htmlspecialchars((string)($product['detail'] ?? '')); ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6">
                <label>Giá</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo (float)$product['price']; ?>" required>
            </div>

            <div class="form-group col-md-6">
                <label>Giá khuyến mãi (sale_price)</label>
                <input type="number" step="0.01" name="sale_price" class="form-control" value="<?php echo htmlspecialchars((string)($product['sale_price'] ?? '')); ?>" placeholder="(Không bắt buộc)">
            </div>
        </div>

        <div class="form-group">
            <label>Ngày ra mắt (launch_date)</label>
            <input type="datetime-local" name="launch_date" class="form-control" value="<?php echo htmlspecialchars($launchLocal); ?>" placeholder="(Không bắt buộc)">
        </div>

        <div class="form-group">
            <label>Hình ảnh</label>
            <?php
                $imgSrc = (PATH_TO_ASSETS . 'img/hinh1.jpg');
                if (!empty($product['image'])) {
                    $file = (string)$product['image'];
                    $inUploads = ROOT_PATH . '/uploads/images/' . $file;
                    $inAssets  = ROOT_PATH . '/site/assets/img/' . $file;
                    if (is_file($inUploads)) {
                        $imgSrc = PATH_TO_IMAGES . $file;
                    } elseif (is_file($inAssets)) {
                        $imgSrc = PATH_TO_ASSETS . 'img/' . $file;
                    }
                }
            ?>
            <div style="margin-bottom:10px">
                <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="" style="max-width:160px;height:auto;border-radius:8px;">
            </div>
            <input type="file" name="image" class="form-control-file">
            <small class="form-text text-muted">Nếu không chọn ảnh mới, hệ thống sẽ giữ ảnh cũ.</small>
        </div>

        <div class="form-group">
            <label>Tag</label>
            <input type="text" name="tag" class="form-control" value="<?php echo htmlspecialchars((string)($product['tag'] ?? '')); ?>" placeholder="VD: new, hot, sale">
        </div>

        <div class="form-group">
            <label>Trạng thái</label>
            <select name="status" class="form-control" required>
                <option value="1" <?php echo ((int)$product['status'] === 1) ? 'selected' : ''; ?>>Hiển thị</option>
                <option value="0" <?php echo ((int)$product['status'] === 0) ? 'selected' : ''; ?>>Ẩn</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        <a class="btn btn-secondary" href="<?php echo BASE_URL . 'admin/product'; ?>">Quay lại</a>
    </form>
</div>

<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR . 'layout1.php';
?>
