<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

$title = "Add category";
ob_start();
?>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
    <h3 class="card-title m-0">Add category</h3>
    <a class="btn btn-sm btn-outline-secondary" href="<?php echo BASE_URL ?>admin/category">
      <i class="fas fa-arrow-left"></i> Back
    </a>
  </div>

  <div class="card-body">
    <form method="post" action="<?php echo BASE_URL ?>admin/category/save">
      <div class="form-group">
        <label>Name</label>
        <input name="cat_name" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Alias (slug)</label>
        <input name="alias" class="form-control" placeholder="auto-generate if blank">
      </div>

      <div class="form-group">
        <label>Parent ID</label>
        <input name="parent_id" type="number" class="form-control" value="0" min="0">
      </div>

      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="1" selected>Visible</option>
          <option value="0">Hidden</option>
        </select>
      </div>

      <button class="btn btn-primary" type="submit">
        <i class="fas fa-save"></i> Save
      </button>
    </form>
  </div>
</div>

<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR . 'layout1.php';
?>
