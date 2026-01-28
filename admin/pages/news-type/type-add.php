<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

$title = 'Add news type';
ob_start();
?>

<div class="card">
  <div class="card-header"><strong>Add type</strong></div>
  <div class="card-body">
    <form method="POST" action="<?php echo BASE_URL . 'admin/news-type/save'; ?>">
      <div class="form-group">
        <label>Name</label>
        <input name="name" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="1" selected>Active</option>
          <option value="0">Hidden</option>
        </select>
      </div>

      <div style="display:flex; gap:10px;">
        <button class="btn btn-success" type="submit">Save</button>
        <a class="btn btn-secondary" href="<?php echo BASE_URL . 'admin/news-type'; ?>">Back</a>
      </div>
    </form>
  </div>
</div>

<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR . 'layout1.php';
?>
