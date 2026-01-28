<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news-type.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$return = isset($_GET['return']) ? (string)$_GET['return'] : (BASE_URL . 'admin/news-type');

$typeModel = new NewsTypeModel();
if ($id > 0) $typeModel->toggleStatus($id);

header('Location: ' . $return);
exit;
