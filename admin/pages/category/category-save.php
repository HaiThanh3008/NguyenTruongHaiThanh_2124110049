<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-category.php';

$categoryModel = new CategoryModel();

try {
  if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    throw new Exception("Invalid request.");
  }

  $catId = isset($_POST['cat_id']) ? (int)$_POST['cat_id'] : 0;

  if ($catId > 0) {
    $categoryModel->update($catId, $_POST);
    $_SESSION['msg'] = "Category updated successfully.";
    $_SESSION['msg-type'] = "success";
  } else {
    $categoryModel->create($_POST);
    $_SESSION['msg'] = "Category created successfully.";
    $_SESSION['msg-type'] = "success";
  }

} catch (Exception $e) {
  $_SESSION['msg'] = "Error: " . $e->getMessage();
  $_SESSION['msg-type'] = "danger";
}

header("Location: " . BASE_URL . "admin/category");
exit;
?>
