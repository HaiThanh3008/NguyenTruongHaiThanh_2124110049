<?php
require_once LIB_DIR . '/database/model-product.php';
require_once LIB_DIR . '/auth.php';

$productModel = new ProductModel();

$cu = current_user();
$isAdmin = is_admin($cu);

// alias from URL
$alias = isset($_GET['product']) ? (string)$_GET['product'] : '';
if ($alias === '') {
    die('Không tìm thấy xe.');
}

$product = $productModel->getByAlias($alias);
if (!$product) {
    die('Xe không tồn tại.');
}

// increase view count
$productModel->incrementView((int)$product['product_id']);
// refresh current view in UI (optional)
if (isset($product['view'])) {
    $product['view'] = (int)$product['view'] + 1;
}

$title = 'Chi tiết xe';
ob_start();
?>

<section class="pd-wrap">
    <div class="pd-top">
        <a class="pd-back" href="<?php echo BASE_URL . 'product'; ?>">← Quay lại danh sách</a>
        <?php if (!empty($product['view'])): ?>
            <div class="pd-view">👁 <?php echo (int)$product['view']; ?> views</div>
        <?php endif; ?>
    </div>

    <h1 class="pd-title"><?php echo htmlspecialchars($product['product_name']); ?></h1>

    <div class="pd-grid">
        <div class="pd-media">
            <div class="pd-img">
                <?php $img = !empty($product['image']) ? (PATH_TO_IMAGES . $product['image']) : (PATH_TO_ASSETS . '/img/hinh1.jpg'); ?>
                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
            </div>
        </div>

        <div class="pd-side">
            <?php
                $cur = !empty($product['sale_price']) ? (float)$product['sale_price'] : (float)$product['price'];
                $old = (float)($product['price'] ?? 0);
                $hasSale = (!empty($product['sale_price']) && $cur > 0 && $old > 0 && $cur < $old);
            ?>

            <div class="pd-card">
                <div class="pd-price">
                    <div class="new"><?php echo number_format($cur, 0, ',', '.'); ?>đ</div>
                    <?php if ($hasSale): ?>
                        <div class="old"><?php echo number_format($old, 0, ',', '.'); ?>đ</div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product['summary'])): ?>
                    <div class="pd-summary"><?php echo htmlspecialchars($product['summary']); ?></div>
                <?php endif; ?>

                <form class="pd-buy" method="POST" action="<?php echo BASE_URL . 'cart/add'; ?>">
                    <input type="hidden" name="product_id" value="<?php echo (int)$product['product_id']; ?>">
                    <div class="pd-qty">
                        <label for="qty">Số lượng</label>
                        <input id="qty" type="number" name="qty" value="1" min="1">
                    </div>
                    <button class="pd-btn" type="submit">🛒 Thêm vào giỏ</button>

                    <?php if ($isAdmin): ?>
                        <a class="pd-btn pd-btn-ghost" href="<?php echo BASE_URL . 'admin/product/edit?product_id=' . (int)$product['product_id']; ?>">✏️ Sửa (Admin)</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <div class="pd-desc">
        <h3>Mô tả chi tiết</h3>
        <div class="pd-desc-body">
            <?php
                $detail = isset($product['detail']) ? (string)$product['detail'] : '';
                echo nl2br(htmlspecialchars($detail));
            ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include_once(LAYOUTS_DIR . '/layout1.php');
?>
