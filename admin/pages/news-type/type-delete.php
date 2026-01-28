<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news-type.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$typeModel = new NewsTypeModel();

if ($id > 0) {
  $ok = $typeModel->delete($id);
  $_SESSION['msg'] = $ok ? 'Deleted.' : 'Delete failed (maybe has news using it).';
  $_SESSION['msg-type'] = $ok ? 'success' : 'danger';
}

header('Location: ' . BASE_URL . 'admin/news-type');
exit;
