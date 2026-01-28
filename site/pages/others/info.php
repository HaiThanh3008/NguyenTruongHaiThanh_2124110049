<?php
require_once LIB_DIR . '/database/model-pages.php';
$pageModel = new PageModel();

// Lấy id từ URL
$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    die("Không tìm thấy nội dung.");
}

// Lấy sản phẩm theo id
$page = $pageModel->getById($id);
if (!$page) {
    die("Nội dung không tồn tại.");
}
?>

<?php
$title = "Thông tin";
ob_start();
?>

<section class="page-content" style="background:rgba(255,255,255,.04);border:1px solid var(--border);border-radius:24px;padding:18px;box-shadow:var(--shadow)">
  <h1 style="margin:0 0 10px;font-weight:950;letter-spacing:.2px">
    <?php echo htmlspecialchars($page['title']); ?>
  </h1>
  <div style="color:var(--muted);line-height:1.7">
    <?php echo nl2br(htmlspecialchars($page['content'])); ?>
  </div>
</section>

<?php
$content = ob_get_clean();
include_once(LAYOUTS_DIR . "/layout1.php");
?>
