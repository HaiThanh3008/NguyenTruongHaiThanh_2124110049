<?php
require_once LIB_DIR . '/database/model-product.php';

$productModel = new ProductModel();
$products = $productModel->getHotProducts([], 1, 0, 8);

// fallback if no rows
if (!$products) {
  $products = $productModel->gettopviewprodcut([], 1, 0, 8);
}
?>

<section class="home-section">
  <div class="home-head">
    <h2 class="section-title">Hot</h2>
    <a class="home-more" href="<?php echo BASE_URL . 'product'; ?>">Xem tất cả</a>
  </div>

  <div class="home-row">
    <?php foreach ($products as $p): ?>
      <?php
        $cur  = !empty($p['sale_price']) ? (float)$p['sale_price'] : (float)$p['price'];
        $link = BASE_URL . 'detail?product=' . $p['alias'];
        $img  = !empty($p['image']) ? (PATH_TO_IMAGES . $p['image']) : (PATH_TO_ASSETS . '/img/hinh1.jpg');
      ?>

      <div class="p-card">
        <span class="p-badge">HOT</span>

        <a class="p-thumb" href="<?php echo $link; ?>">
          <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['product_name']); ?>">
        </a>

        <div class="p-meta">
          <div class="p-name"><?php echo htmlspecialchars($p['product_name']); ?></div>
          <div class="p-price"><?php echo number_format($cur, 0, ',', '.'); ?>đ</div>
        </div>

        <div class="p-actions">
          <a class="p-act" href="<?php echo BASE_URL . 'cart/add?product_id=' . (int)$p['product_id'] . '&qty=1'; ?>" title="Add to cart">🛒</a>
          <a class="p-act" href="<?php echo $link; ?>" title="View detail">👁️</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
