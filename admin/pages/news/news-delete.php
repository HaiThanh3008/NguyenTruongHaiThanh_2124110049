<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$newsModel = new NewsModel();

if ($id > 0) {
  $news = $newsModel->getById($id);
  $ok = $newsModel->delete($id);
  if ($ok && $news && !empty($news['image'])) {
    $abs = ROOT_PATH . '/uploads/news/' . $news['image'];
    if (is_file($abs)) @unlink($abs);
  }
  $_SESSION['msg'] = $ok ? 'Deleted.' : 'Delete failed.';
  $_SESSION['msg-type'] = $ok ? 'success' : 'danger';
}

header('Location: ' . BASE_URL . 'admin/news');
exit;
