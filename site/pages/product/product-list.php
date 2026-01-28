<?php
require_once LIB_DIR . '/database/model-product.php';
require_once LIB_DIR . '/paging.php';
require_once LIB_DIR . '/auth.php';

$productModel = new ProductModel();

$cu = current_user();
$isAdmin = is_admin($cu);

/* ===== FILTER ===== */
$filters = [];

if (isset($_GET['cat']))       $filters['cat_id']    = (int)$_GET['cat'];
if (isset($_GET['search']))    $filters['search']    = $_GET['search'];
if (isset($_GET['min_price'])) $filters['min_price'] = (float)$_GET['min_price'];
if (isset($_GET['max_price'])) $filters['max_price'] = (float)$_GET['max_price'];

/* ===== PAGING ===== */
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$limit  = LIMIT;
$offset = ($currentPage - 1) * $limit;

/* ===== DATA ===== */
$products   = $productModel->getAll($filters, 1, 0, $limit, $offset);
$totalItems = $productModel->getCount($filters);

/* ===== BASE PATH (GIỮ FILTER, BỎ PAGE) ===== */
$params = $_GET;
unset($params['page']);
$queryString = http_build_query($params);

$basePath = BASE_URL . 'product';
if (!empty($queryString)) 
{
    $basePath .= '?' . $queryString;
}

/* ===== PAGINATION HTML ===== */
$pagingLink = paging($totalItems, $basePath, $currentPage);
?>

<?php
$title = "Danh sách xe";
ob_start();
?>

<section class="products">
    <?php if ($products && count($products) > 0): ?>
        <h2 class="section-title">Danh sách sản phẩm</h2>

        <div class="product-grid">
            <?php foreach ($products as $p): ?>
                <?php
                    $cur  = !empty($p['sale_price']) ? (float)$p['sale_price'] : (float)$p['price'];
                    $link = BASE_URL . 'detail?product=' . $p['alias'];
                    $img  = !empty($p['image']) ? (PATH_TO_IMAGES . $p['image']) : (PATH_TO_ASSETS . '/img/hinh1.jpg');
                ?>

                <div class="p-card">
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
                        <?php if ($isAdmin): ?>
                            <a class="p-act" href="<?php echo BASE_URL . 'admin/product/edit?product_id=' . (int)$p['product_id']; ?>" title="Edit (Admin)">✏️</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php echo $pagingLink; ?>
    <?php else: ?>
        <h2 class="section-title">Không tìm thấy xe phù hợp</h2>
        <p style="color:var(--muted);margin:0">Hãy thử đổi từ khóa hoặc điều chỉnh mức giá.</p>
    <?php endif; ?>
</section>

<?php
$content = ob_get_clean();
include_once(LAYOUTS_DIR . "/layout1.php");
?>
