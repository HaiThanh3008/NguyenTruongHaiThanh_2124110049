<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news-type.php';

$typeModel = new NewsTypeModel();
$types = $typeModel->getAll();

$title = 'News types';
ob_start();
?>

<?php if (isset($_SESSION['msg'])): ?>
  <div class="alert alert-<?php echo htmlspecialchars($_SESSION['msg-type'] ?? 'info'); ?>">
    <?php echo $_SESSION['msg']; unset($_SESSION['msg'], $_SESSION['msg-type']); ?>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap:10px;">
      <strong>News types</strong>
      <a class="btn btn-sm btn-success" href="<?php echo BASE_URL . 'admin/news-type/add'; ?>">
        <i class="fas fa-plus"></i> Add type
      </a>
    </div>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th style="width:80px;">ID</th>
            <th>Name</th>
            <th style="width:260px;">Slug</th>
            <th style="width:120px;">Status</th>
            <th style="width:160px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($types)): ?>
            <tr><td colspan="5" class="text-center text-muted">No types.</td></tr>
          <?php else: ?>
            <?php foreach ($types as $t): ?>
              <?php $returnUrl = $_SERVER['REQUEST_URI'] ?? (BASE_URL . 'admin/news-type'); ?>
              <tr>
                <td><?php echo (int)$t['id']; ?></td>
                <td style="font-weight:700;"><?php echo htmlspecialchars((string)$t['name']); ?></td>
                <td><?php echo htmlspecialchars((string)($t['slug'] ?? '')); ?></td>
                <td>
                  <a href="<?php echo BASE_URL . 'admin/news-type/toggle?id=' . (int)$t['id'] . '&return=' . urlencode($returnUrl); ?>" style="text-decoration:none;">
                    <?php if ((int)$t['status'] === 1): ?>
                      <span class="badge badge-success">Active</span>
                    <?php else: ?>
                      <span class="badge badge-secondary">Hidden</span>
                    <?php endif; ?>
                  </a>
                </td>
                <td style="white-space:nowrap;">
                  <a class="btn btn-success btn-sm" href="<?php echo BASE_URL . 'admin/news-type/edit?id=' . (int)$t['id']; ?>"><i class="fas fa-edit"></i></a>
                  <a class="btn btn-danger btn-sm" href="<?php echo BASE_URL . 'admin/news-type/delete?id=' . (int)$t['id']; ?>" onclick="return confirm('Delete this type?');"><i class="fas fa-trash"></i></a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR . 'layout1.php';
?>
