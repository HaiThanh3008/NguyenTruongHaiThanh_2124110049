<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news.php';
require_once LIB_DIR . '/database/model-news-type.php';

$newsModel = new NewsModel();
$typeModel = new NewsTypeModel();
$types = $typeModel->getAll();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$news = $id ? $newsModel->getById($id) : null;

if (!$news) {
  $_SESSION['msg'] = 'News not found.';
  $_SESSION['msg-type'] = 'warning';
  header('Location: ' . BASE_URL . 'admin/news');
  exit;
}

$title = 'Edit news';
ob_start();
?>

<div class="card">
  <div class="card-header">
    <strong>Edit news</strong>
  </div>

  <div class="card-body">
    <form method="POST" action="<?php echo BASE_URL . 'admin/news/save'; ?>" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?php echo (int)$news['id']; ?>">

      <div class="form-group">
        <label>Title</label>
        <input name="title" class="form-control" required value="<?php echo htmlspecialchars((string)$news['title']); ?>">
      </div>

      <div class="form-group">
        <label>Type</label>
        <select name="type_id" class="form-control" required>
          <?php foreach ($types as $t): ?>
            <option value="<?php echo (int)$t['id']; ?>" <?php echo ((int)$t['id'] === (int)$news['type_id']) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars((string)$t['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label>Summary</label>
        <textarea name="summary" class="form-control" rows="3"><?php echo htmlspecialchars((string)($news['summary'] ?? '')); ?></textarea>
      </div>

      <div class="form-group">
        <label>Content</label>
        <textarea name="content" class="form-control" rows="8"><?php echo htmlspecialchars((string)($news['content'] ?? '')); ?></textarea>
      </div>

      <div class="form-group">
        <label>Current image</label>
        <div style="margin:8px 0;">
          <?php if (!empty($news['image']) && is_file(ROOT_PATH . '/uploads/news/' . $news['image'])): ?>
            <img src="<?php echo BASE_URL . 'uploads/news/' . rawurlencode($news['image']); ?>" style="max-width:240px; height:auto;" alt="">
          <?php else: ?>
            <span class="text-muted">(none)</span>
          <?php endif; ?>
        </div>
        <label>Replace image (upload)</label>
        <input type="file" name="image" class="form-control" accept="image/*">
      </div>

      <div class="form-group">
        <label>Status</label>
        <select name="status" class="form-control">
          <option value="1" <?php echo ((int)$news['status'] === 1) ? 'selected' : ''; ?>>Visible</option>
          <option value="0" <?php echo ((int)$news['status'] === 0) ? 'selected' : ''; ?>>Hidden</option>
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
