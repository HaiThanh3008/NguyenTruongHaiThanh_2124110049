<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-category.php';
$categoryModel = new CategoryModel();

$catId = isset($_GET['cat_id']) ? (int)$_GET['cat_id'] : 0;
if ($catId > 0) {
  $categoryModel->remove($catId);
  $_SESSION['msg'] = "Category deleted permanently.";
  $_SESSION['msg-type'] = "success";
} else {
  $_SESSION['msg'] = "Invalid category id.";
  $_SESSION['msg-type'] = "warning";
}

header("Location: " . BASE_URL . "admin/category/trash");
exit;
?>
