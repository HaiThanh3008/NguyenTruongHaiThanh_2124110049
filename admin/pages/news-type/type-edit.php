<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news-type.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$typeModel = new NewsTypeModel();
$type = $id ? $typeModel->getById($id) : null;

if (!$type) {
  $_SESSION['msg'] = 'Type not found.';
  $_SESSION['msg-type'] = 'warning';
  header('Location: ' . BASE_URL . 'admin/news-type');
  exit;
}

$title = 'Edit news type';
ob_start();
?>

<div class="card">
  <div class="card-header"><strong>Edit type</strong></div>
  <div class="card-body">
    <form method="POST" action="<?php echo BASE_URL . 'admin/news-type/save'; ?>">
      <input type="hidden" name="id" value="<?php echo (int)$type['id']; ?>">

      <div class="form-group">
        <label>Name</label>
        <input name="name" class="form-control" required value="<?php echo htmlspecialchars((string)$type['name']); ?>">
      </div>

      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="1" <?php echo ((int)$type['status']===1)?'selected':''; ?>>Active</option>
          <option value="0" <?php echo ((int)$type['status']===0)?'selected':''; ?>>Hidden</option>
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
