<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news.php';
require_once LIB_DIR . '/database/model-news-type.php';
require_once LIB_DIR . '/paging.php';

$newsModel = new NewsModel();
$typeModel = new NewsTypeModel();
$types = $typeModel->getAll();

$typeId = isset($_GET['type']) ? (int)$_GET['type'] : 0;
if ($typeId < 0) $typeId = 0;

$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$limit  = LIMIT;
$offset = ($currentPage - 1) * $limit;

$rows   = $newsModel->adminGetAll($limit, $offset, $typeId ?: null);
$total  = $newsModel->adminCountAll($typeId ?: null);

$params = $_GET;
unset($params['page']);
$queryString = http_build_query($params);
$basePath = BASE_URL . 'admin/news';
if (!empty($queryString)) $basePath .= '?' . $queryString;
$pagingLink = paging($total, $basePath, $currentPage);

$title = 'News list';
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
      <div>
        <strong>News list</strong>
      </div>
      <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
        <form method="GET" action="<?php echo BASE_URL . 'admin/news'; ?>" style="display:flex; gap:8px; align-items:center; margin:0;">
          <select name="type" class="form-control form-control-sm" style="min-width:220px;">
            <option value="0">-- All types --</option>
            <?php foreach ($types as $t): ?>
              <option value="<?php echo (int)$t['id']; ?>" <?php echo ((int)$t['id'] === $typeId) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars((string)$t['name']); ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-sm btn-outline-primary" type="submit">Filter</button>
        </form>
        <a class="btn btn-sm btn-success" href="<?php echo BASE_URL . 'admin/news/add'; ?>">
          <i class="fas fa-plus"></i> Add news
        </a>
      </div>
    </div>
  </div>

  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead>
          <tr>
            <th style="width:80px;">ID</th>
            <th>Title</th>
            <th style="width:220px;">Type</th>
            <th style="width:160px;">Image</th>
            <th style="width:120px;">Status</th>
            <th style="width:160px;">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$rows || $rows->num_rows === 0): ?>
            <tr><td colspan="6" class="text-center text-muted">No news.</td></tr>
          <?php else: ?>
            <?php while ($n = $rows->fetch_assoc()): ?>
              <?php
                $img = PATH_TO_ASSETS . 'img/hinh1.jpg';
                if (!empty($n['image'])) {
                  $file = (string)$n['image'];
                  $abs = ROOT_PATH . '/uploads/news/' . $file;
                  if (is_file($abs)) $img = BASE_URL . 'uploads/news/' . rawurlencode($file);
                }
                $returnUrl = $_SERVER['REQUEST_URI'] ?? (BASE_URL . 'admin/news');
              ?>
              <tr>
                <td><?php echo (int)$n['id']; ?></td>
                <td>
                  <div style="font-weight:700;"><?php echo htmlspecialchars((string)$n['title']); ?></div>
                  <div class="text-muted" style="font-size:12px;">Slug: <?php echo htmlspecialchars((string)($n['slug'] ?? '')); ?></div>
                </td>
                <td><?php echo htmlspecialchars((string)($n['type_name'] ?? '')); ?></td>
                <td>
                  <img src="<?php echo htmlspecialchars($img); ?>" alt="" style="max-width:140px; height:auto;">
                </td>
                <td>
                  <a href="<?php echo BASE_URL . 'admin/news/toggle?id=' . (int)$n['id'] . '&return=' . urlencode($returnUrl); ?>" style="text-decoration:none;">
                    <?php if ((int)$n['status'] === 1): ?>
                      <span class="badge badge-success"><i class="far fa-eye"></i> Visible</span>
                    <?php else: ?>
                      <span class="badge badge-secondary"><i class="far fa-eye-slash"></i> Hidden</span>
                    <?php endif; ?>
                  </a>
                </td>
                <td style="white-space:nowrap;">
                  <a class="btn btn-success btn-sm" title="Edit" href="<?php echo BASE_URL . 'admin/news/edit?id=' . (int)$n['id']; ?>">
                    <i class="fas fa-edit"></i>
                  </a>
                  <a class="btn btn-danger btn-sm" title="Delete" href="<?php echo BASE_URL . 'admin/news/delete?id=' . (int)$n['id']; ?>" onclick="return confirm('Delete this news?');">
                    <i class="fas fa-trash"></i>
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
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
