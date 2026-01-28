<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news-type.php';

$typeModel = new NewsTypeModel();
$types = $typeModel->getAll();

$title = 'Add news';
ob_start();
?>

<div class="card">
  <div class="card-header">
    <strong>Add news</strong>
  </div>

  <div class="card-body">
    <form method="POST" action="<?php echo BASE_URL . 'admin/news/save'; ?>" enctype="multipart/form-data">
      <div class="form-group">
        <label>Title</label>
        <input name="title" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Type</label>
        <select name="type_id" class="form-control" required>
          <?php foreach ($types as $t): ?>
            <option value="<?php echo (int)$t['id']; ?>"><?php echo htmlspecialchars((string)$t['name']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Summary</label>
        <textarea name="summary" class="form-control" rows="3"></textarea>
      </div>

      <div class="form-group">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="8"></textarea>
      </div>

      <div class="form-group">
        <label>Image (upload)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>

      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="1" selected>Visible</option>
          <option value="0">Hidden</option>
        </select>
      </div>

      <div style="display:flex; gap:10px;">
        <button class="btn btn-success" type="submit">Save</button>
        <a class="btn btn-secondary" href="<?php echo BASE_URL . 'admin/news'; ?>">Back</a>
      </div>
    </form>
  </div>
</div>

<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR . 'layout1.php';
?>
