<?php
require_once LIB_DIR . '/database/model-news.php';
require_once LIB_DIR . '/database/model-news-type.php';
require_once LIB_DIR . '/paging.php';

$model = new NewsModel();
$typeModel = new NewsTypeModel();
$typeId = isset($_GET['type']) ? (int)$_GET['type'] : 0;
if ($typeId < 0) $typeId = 0;
$currentType = $typeId ? $typeModel->getById($typeId) : null;

$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$limit  = 5;
$offset = ($page - 1) * $limit;


$list  = $model->getAll($limit, $offset, $typeId ?: null);
$total = (int)$model->countAll($typeId ?: null);

$title = $currentType ? ("Tin tức: " . ($currentType['name'] ?? '')) : "Tin tức";
ob_start();
?>
<section class="news-list">
  <h2><?php echo htmlspecialchars($title); ?></h2>

  <?php if ($list && mysqli_num_rows($list) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($list)): ?>
      <div class="news-item" style="margin-bottom:20px">
        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <?php if (!empty($row['image'])): ?>
          <div style="margin:10px 0">
            <img src="<?php echo BASE_URL . 'uploads/news/' . rawurlencode($row['image']); ?>" alt="" style="max-width:280px; height:auto; display:block;">
          </div>
        <?php endif; ?>
        <p><?php echo htmlspecialchars($row['summary'] ?? ''); ?></p>
        <a href="<?php echo BASE_URL . 'news-detail?id=' . (int)$row['id']; ?>">Xem chi tiết</a>
      </div>
    <?php endwhile; ?>

    <?php
      $base = BASE_URL . 'news' . ($typeId ? ('?type=' . (int)$typeId) : '');
      echo paging($total, $base, $page, $limit);
    ?>
  <?php else: ?>
    <p>Chưa có tin tức.</p>
  <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
include_once(LAYOUTS_DIR . "/layout1.php");
?>