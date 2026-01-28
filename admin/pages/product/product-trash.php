<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();
require_once LIB_DIR . '/database/model-product.php';
$title = "Product list";
$productModel = new ProductModel();
$filters = [];
if (isset($_GET['search']) && trim($_GET['search']) !== '') {
    $filters['search'] = trim($_GET['search']);
}
$products = $productModel->getAll($filters, -1, 1, -1, 0);/// lay tat cả san pham trong trsah
ob_start();
?>
<div class="alert <?php
    if (isset($_SESSION['msg-type'])) {
        echo 'alert-' . $_SESSION['msg-type'];
    }
?>">
    <?php
    if (isset($_SESSION['msg'])) {
        echo $_SESSION['msg'];
        unset($_SESSION['msg'], $_SESSION['msg-type']);
    }
    ?>
</div>

  <div class="card-body">


    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th style="width:80px;">ID</th>
            <th>Product name</th>
            <th >Image</th>
            <th >Price</th>
            <th >Status</th>
            <th >Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$products): ?>
            <tr><td colspan="6" class="text-center text-muted">No products.</td></tr>
          <?php else: ?>
            <?php foreach ($products as $p): ?>
              <?php
                // Image compatibility (uploads/images first, then site/assets/img)
                $img = (PATH_TO_ASSETS . 'img/hinh1.jpg');
                if (!empty($p['image'])) {
                    $file = (string)$p['image'];
                    $inUploads = ROOT_PATH . '/uploads/images/' . $file;
                    $inAssets  = ROOT_PATH . '/site/assets/img/' . $file;
                    if (is_file($inUploads)) {
                        $img = PATH_TO_IMAGES . $file;
                    } elseif (is_file($inAssets)) {
                        $img = PATH_TO_ASSETS . 'img/' . $file;
                    }
                }
              ?>
              <tr>
                <td><?php echo (int)$p['product_id']; ?></td>
                <td><?php echo htmlspecialchars($p['product_name']); ?></td>
                <td>
                  <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['product_name']); ?>"
                       style="max-width:120px; height:auto;">
                </td>
                <td><?php echo number_format((float)$p['price'], 0, ',', '.'); ?>đ</td>
                <td>
                  <?php if ((int)$p['status'] === 1): ?>
                    <span class="badge badge-success"><i class="far fa-eye"></i> Visible</span>
                  <?php else: ?>
                    <span class="badge badge-secondary"><i class="far fa-eye-slash"></i> Hidden</span>
                  <?php endif; ?>
                </td>
                <td>
                    <a class="btn btn-success" href="<?php echo BASE_URL; ?>admin/product/restore?product_id=<?php echo (int)$p['product_id']; ?>">
                    <i class="fas fa-trash-restore   mx-1"></i>
                    </a>
                    <a href="<?php echo BASE_URL; ?>admin/product/remove?product_id=<?php echo (int)$p['product_id']; ?>">
                    <i class="far fa-window-close btn btn-danger mx-1"></i>
                    </a>
                  
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR . 'layout1.php';
?>
