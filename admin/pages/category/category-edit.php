<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-category.php';

$categoryModel = new CategoryModel();
$catId = isset($_GET['cat_id']) ? (int)$_GET['cat_id'] : 0;
$cat = $catId > 0 ? $categoryModel->getById($catId) : null;

if (!$cat) {
  $_SESSION['msg'] = "Category not found.";
  $_SESSION['msg-type'] = "warning";
  header("Location: " . BASE_URL . "admin/category");
  exit;
}

$title = "Edit category";
ob_start();
?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
    <h3 class="card-title m-0">Edit category #<?php echo (int)$cat['cat_id']; ?></h3>
    <a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL ?>admin/category">
      <i class="fas fa-arrow-left"></i> Back
    </a>
  </div>

  <div class="card-body">
    <form method="post" action="<?php echo BASE_URL ?>admin/category/save">
      <input type="hidden" name="cat_id" value="<?php echo (int)$cat['cat_id']; ?>">

      <div class="form-group">
        <label>Name</label>
        <input name="cat_name" class="form-control" required
               value="<?php echo htmlspecialchars($cat['cat_name']); ?>">
      </div>

      <div class="form-group">
        <label>Alias (slug)</label>
        <input name="alias" class="form-control"
               value="<?php echo htmlspecialchars($cat['alias']); ?>">
      </div>

      <div class="form-group">
        <label>Parent ID</label>
        <input name="parent_id" type="number" class="form-control" min="0"
               value="<?php echo (int)($cat['parent_id'] ?? 0); ?>">
      </div>

      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="1" <?php echo ((int)$cat['status'] === 1) ? 'selected' : ''; ?>>Visible</option>
          <option value="0" <?php echo ((int)$cat['status'] === 0) ? 'selected' : ''; ?>>Hidden</option>
        </select>
      </div>

      <button class="btn btn-primary" type="submit">
        <i class="fas fa-save"></i> Save changes
      </button>
    </form>
  </div>
</div>

<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR . 'layout1.php';
?>
