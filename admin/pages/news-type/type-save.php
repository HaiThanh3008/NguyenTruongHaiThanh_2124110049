<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news-type.php';

function slugify_type(string $text): string {
  $text = mb_strtolower($text, 'UTF-8');
  $text = preg_replace('~[\s]+~u', '-', $text);
  $text = preg_replace('~[^\pL\pN\-]+~u', '', $text);
  $text = trim($text, '-');
  return $text ?: 'type';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ' . BASE_URL . 'admin/news-type');
  exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim((string)($_POST['name'] ?? ''));
$status = (int)($_POST['status'] ?? 1);

$typeModel = new NewsTypeModel();
$data = ['name' => $name, 'slug' => slugify_type($name), 'status' => $status];

$ok = $id > 0 ? $typeModel->update($id, $data) : $typeModel->create($data);

$_SESSION['msg'] = $ok ? 'Saved successfully.' : 'Save failed.';
$_SESSION['msg-type'] = $ok ? 'success' : 'danger';
header('Location: ' . BASE_URL . 'admin/news-type');
exit;
