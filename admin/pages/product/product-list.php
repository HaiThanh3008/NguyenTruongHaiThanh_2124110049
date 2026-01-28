<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-product.php';
require_once LIB_DIR . '/paging.php';

$productModel = new ProductModel();


$filters = [];
if (isset($_GET['cat']))       $filters['cat_id']    = (int)$_GET['cat'];
if (isset($_GET['search']))    $filters['search']    = $_GET['search'];
if (isset($_GET['min_price'])) $filters['min_price'] = (float)$_GET['min_price'];
if (isset($_GET['max_price'])) $filters['max_price'] = (float)$_GET['max_price'];


$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$limit  = LIMIT;
$offset = ($currentPage - 1) * $limit;


// Show all non-trash products in admin (both visible & hidden)
$products   = $productModel->getAll($filters, -1, 0, $limit, $offset);
$totalItems = $productModel->getCount($filters, -1, 0);


$params = $_GET;
unset($params['page']);
$queryString = http_build_query($params);

$basePath = BASE_URL . 'admin/product';
if (!empty($queryString)) {
    $basePath .= '?' . $queryString;
}

$pagingLink = paging($totalItems, $basePath, $currentPage);

$title = "Product list";
ob_start();
?>

<?php if (isset($_SESSION['msg'])): ?>
  <div class="alert alert-<?php echo htmlspecialchars($_SESSION['msg-type'] ?? 'info'); ?>">
    <?php echo $_SESSION['msg']; unset($_SESSION['msg'], $_SESSION['msg-type']); ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
      <div>
        <strong>Product list</strong>
        <a class="btn btn-sm btn-outline-secondary ml-2" href="<?php echo BASE_URL . 'admin/product/trash'; ?>">
          <i class="far fa-trash-alt"></i> Trash
        </a>
      </div>
      <div>
        <a class="btn btn-sm btn-success" href="<?php echo BASE_URL . 'admin/product/add'; ?>">
          <i class="fas fa-plus"></i> Add product
        </a>
      </div>
    </div>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th style="width:80px;">ID</th>
            <th>Product name</th>
            <th style="width:160px;">Image</th>
            <th style="width:150px;">Price</th>
            <th style="width:140px;">Status</th>
            <th style="width:160px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$products): ?>
            <tr><td colspan="6" class="text-center text-muted">No products.</td></tr>
          <?php else: ?>
            <?php foreach ($products as $p): ?>
              <?php
                // Image compatibility:
                // - new uploads go to /uploads/images (PATH_TO_IMAGES)
                // - older uploads might still exist in /site/assets/img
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

                // Keep current list URL so toggle can redirect back correctly
                $returnUrl = $_SERVER['REQUEST_URI'] ?? (BASE_URL . 'admin/product');
              ?>
              <tr>
                <td><?php echo (int)$p['product_id']; ?></td>
                <td><?php echo htmlspecialchars($p['product_name']); ?></td>
                <td>
                  <img
                    src="<?php echo htmlspecialchars($img); ?>"
                    alt="<?php echo htmlspecialchars($p['product_name']); ?>"
                    style="max-width:140px; height:auto; border-radius:8px;">
                </td>
                <td style="white-space:nowrap;">
                  <?php echo number_format((float)$p['price'], 0, ',', '.'); ?>đ
                </td>
                <td>
                  <a
                    href="<?php echo BASE_URL . 'admin/product/toggle?product_id=' . (int)$p['product_id'] . '&return=' . urlencode($returnUrl); ?>"
                    style="text-decoration:none;">
                    <?php if ((int)$p['status'] === 1): ?>
                      <span class="badge badge-success"><i class="far fa-eye"></i> Visible</span>
                    <?php else: ?>
                      <span class="badge badge-secondary"><i class="far fa-eye-slash"></i> Hidden</span>
                    <?php endif; ?>
                  </a>
                </td>
                <td style="white-space:nowrap;">
                  <a class="btn btn-success btn-sm" title="Edit" href="<?php echo BASE_URL . 'admin/product/edit?product_id=' . (int)$p['product_id']; ?>">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a class="btn btn-danger btn-sm" title="Move to trash" href="<?php echo BASE_URL . 'admin/product/delete?product_id=' . (int)$p['product_id']; ?>">
                    <i class="fas fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php echo $pagingLink; ?>
  </div>
</div>

<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR . 'layout1.php';
?>