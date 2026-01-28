<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-category.php';
require_once LIB_DIR . '/paging.php';

$categoryModel = new CategoryModel();

$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$limit  = LIMIT;
$offset = ($currentPage - 1) * $limit;

$cats = $categoryModel->getTrash($limit, $offset);
$totalItems = $categoryModel->countAll(1);

$basePath = BASE_URL . 'admin/category/trash';
$pagingLink = paging($totalItems, $basePath, $currentPage);

$title = "Category trash";
ob_start();
?>

<?php if (isset($_SESSION['msg'])): ?>
  <div class="alert alert-<?php echo htmlspecialchars($_SESSION['msg-type'] ?? 'info'); ?>">
    <?php echo $_SESSION['msg']; unset($_SESSION['msg'], $_SESSION['msg-type']); ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
    <h3 class="card-title m-0">Category trash</h3>
    <a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL ?>admin/category">
      <i class="fas fa-arrow-left"></i> Back
    </a>
  </div>

  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped table-hover m-0">
        <thead>
          <tr>
            <th style="width:80px;">ID</th>
            <th>Name</th>
            <th style="width:140px;">Alias</th>
            <th style="width:220px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($cats)): ?>
            <tr><td colspan="4" class="text-center p-4 text-muted">Trash is empty.</td></tr>
          <?php else: ?>
            <?php foreach ($cats as $c): ?>
              <tr>
                <td><?php echo (int)$c['cat_id']; ?></td>
                <td><?php echo htmlspecialchars($c['cat_name']); ?></td>
                <td><?php echo htmlspecialchars($c['alias']); ?></td>
                <td style="white-space:nowrap;">
                  <a class="btn btn-sm btn-outline-success"
                     href="<?php echo BASE_URL . 'admin/category/restore?cat_id=' . (int)$c['cat_id']; ?>">
                    <i class="fas fa-undo"></i>
                  </a>
                  <a class="btn btn-sm btn-outline-danger"
                     onclick="return confirm('Delete permanently?')"
                     href="<?php echo BASE_URL . 'admin/category/remove?cat_id=' . (int)$c['cat_id']; ?>">
                    <i class="fas fa-times"></i>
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
