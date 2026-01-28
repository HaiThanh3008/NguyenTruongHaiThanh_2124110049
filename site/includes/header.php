<?php
require_once dirname(__DIR__, 2) . '/config.php';
require_once LIB_DIR . '/database/model-news-type.php';
require_once LIB_DIR . '/database/model-pages.php';
require_once LIB_DIR . '/database/model-category.php';
require_once LIB_DIR . '/auth.php';
require_once LIB_DIR . '/cart.php';

$newsTypeModel = new NewsTypeModel();
$newsTypes = $newsTypeModel->getAllActive();

$pageModel = new PageModel();
$pages = $pageModel->getAll(1, 0);

$categoryModel = new CategoryModel();
$categories = $categoryModel->getAll(false);
$categories = array_values(array_filter($categories, function($c){
    return (int)($c['status'] ?? 0) === 1 && (int)($c['trash'] ?? 0) === 0;
}));
$cu = current_user();
$isAdmin = is_admin($cu);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Hai Thanh Shop</title>
    <!-- Header / Nav / Dropdown -->
    <link rel="stylesheet" href="<?php echo PATH_TO_ASSETS . "/css/" ?>style-common.css">
    <!-- Main theme (Home / List / Detail) -->
    <link rel="stylesheet" href="<?php echo PATH_TO_ASSETS . "/css/" ?>auto-theme.css">
    <!-- Minimal square theme overrides (loaded last) -->
    <link rel="stylesheet" href="<?php echo PATH_TO_ASSETS . "/css/" ?>minimal.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="logo">HaiThanh<span>Shop</span></div>

    <nav class="nav">
        <a href="<?php echo BASE_URL ?>">Trang chủ</a>

        <!-- PRODUCT DROPDOWN -->
        <div class="mod-dropdown">
            <span class="drop-down">Sản phẩm</span>
            <div class="dropdown-content">
                <a href="<?php echo BASE_URL . 'product'; ?>">Tất cả sản phẩm</a>
                <?php foreach($categories as $c) :?>
                    <a href="<?php echo BASE_URL . 'product?cat=' . (int)$c['cat_id']; ?>">
                        <?php echo htmlspecialchars((string)$c['cat_name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- NEWS DROPDOWN (4 types from DB) -->
        <div class="mod-dropdown">
            <span class="drop-down">Tin tức</span>
            <div class="dropdown-content">
                <?php foreach($newsTypes as $t) :?>
                    <a href="<?php echo BASE_URL . 'news?type=' . (int)$t['id']; ?>">
                        <?php echo htmlspecialchars((string)$t['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- INFO DROPDOWN (pages) - removed "Tin tức" -->
        <div class="mod-dropdown">
            <span class="drop-down">Thông tin</span>
            <div class="dropdown-content">
                <?php foreach($pages as $p) :?>
                    <a href="<?php echo BASE_URL . 'info?id=' . (int)$p['page_id']; ?>">
                        <?php echo htmlspecialchars((string)$p['title']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- USER DROPDOWN -->
        <div class="mod-dropdown">
            <span class="drop-down">
                <?php if ($cu): ?>
                    👤 <?php echo htmlspecialchars((string)($cu['username'] ?? 'Tài khoản')); ?>
                <?php else: ?>
                    Tài khoản
                <?php endif; ?>
            </span>
            <div class="dropdown-content">
                <a href="<?php echo BASE_URL . 'cart'; ?>">🛒 Giỏ hàng (<?php echo cart_count_items(); ?>)</a>
                <?php if (!$cu): ?>
                    <a href="<?php echo BASE_URL . 'user/login'; ?>">Đăng nhập</a>
                    <a href="<?php echo BASE_URL . 'user/register'; ?>">Đăng ký</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL . 'user/profile'; ?>">Hồ sơ</a>
                    <a href="<?php echo BASE_URL . 'user/change-password'; ?>">Đổi mật khẩu</a>
                    <?php if ($isAdmin): ?>
                        <a href="<?php echo BASE_URL . 'admin'; ?>">Quản trị (Admin)</a>
                    <?php endif; ?>
                    <a href="<?php echo BASE_URL . 'user/logout'; ?>">Đăng xuất</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <form class="search-box" method="GET" action ="<?php echo BASE_URL . 'product'?>"> 
        <input type="text" id="search" name="search" placeholder="Tìm theo tên..." value="<?php if (isset($_GET['search'])) echo htmlspecialchars(($_GET['search']))?>">
        <button type="submit">Tìm</button>
    </form>
</header>

<script>
// Dropdown: click to toggle (mobile friendly)
(function(){
  const dropdowns = document.querySelectorAll('.mod-dropdown');
  dropdowns.forEach(dd => {
    const btn = dd.querySelector('.drop-down');
    const menu = dd.querySelector('.dropdown-content');
    if (!btn || !menu) return;

    btn.addEventListener('click', (e) => {
      // prevent nav click selection
      e.preventDefault();
      e.stopPropagation();
      // close others
      dropdowns.forEach(x => { if (x !== dd) x.classList.remove('open'); });
      dd.classList.toggle('open');
    });
  });

  document.addEventListener('click', () => {
    dropdowns.forEach(x => x.classList.remove('open'));
  });
})();
</script>

