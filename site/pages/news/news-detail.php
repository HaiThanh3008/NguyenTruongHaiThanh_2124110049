<?php
require_once LIB_DIR . '/database/model-news.php';

$model = new NewsModel();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$news = $model->getById($id);

$title = "Chi tiết tin";
ob_start();
?>
<section class="news-detail">
  <?php if (!$news): ?>
    <h2>Tin không tồn tại</h2>
  <?php else: ?>
    <h2><?php echo htmlspecialchars($news['title']); ?></h2>
    <p><small><?php echo htmlspecialchars($news['created_at'] ?? ''); ?></small></p>
    <div><?php echo nl2br(htmlspecialchars($news['content'] ?? '')); ?></div>
    <p style="margin-top:16px">
      <a href="<?php echo BASE_URL . 'news'; ?>">&laquo; Quay lại danh sách</a>
    </p>
  <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
include_once(LAYOUTS_DIR . "/layout1.php");
?>