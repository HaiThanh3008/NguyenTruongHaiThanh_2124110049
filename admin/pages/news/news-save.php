<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

require_once LIB_DIR . '/database/model-news.php';

function slugify(string $text): string {
  $text = mb_strtolower($text, 'UTF-8');
  $text = preg_replace('~[\s]+~u', '-', $text);
  $text = preg_replace('~[^\pL\pN\-]+~u', '', $text);
  $text = trim($text, '-');
  return $text ?: 'news';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ' . BASE_URL . 'admin/news');
  exit;
}

$newsModel = new NewsModel();

$id      = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$title   = trim((string)($_POST['title'] ?? ''));
$typeId  = (int)($_POST['type_id'] ?? 0);
$summary = trim((string)($_POST['summary'] ?? ''));
$content = trim((string)($_POST['content'] ?? ''));
$status  = (int)($_POST['status'] ?? 1);
$slug    = slugify($title);

// Upload image
$uploadDir = ROOT_PATH . '/uploads/news/';
if (!is_dir($uploadDir)) @mkdir($uploadDir, 0777, true);

$imageName = '';
if ($id > 0) {
  $old = $newsModel->getById($id);
  if ($old && !empty($old['image'])) $imageName = (string)$old['image'];
}

if (isset($_FILES['image']) && is_array($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
  $tmp = $_FILES['image']['tmp_name'];
  $orig = basename((string)$_FILES['image']['name']);
  $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
  if (in_array($ext, ['jpg','jpeg','png','webp'], true)) {
    $imageName = 'news_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
    move_uploaded_file($tmp, $uploadDir . $imageName);
  }
}

$data = [
  'title' => $title,
  'slug' => $slug,
  'type_id' => $typeId,
  'summary' => $summary,
  'content' => $content,
  'image' => $imageName,
  'status' => $status,
];

$ok = $id > 0 ? $newsModel->update($id, $data) : $newsModel->create($data);

$_SESSION['msg'] = $ok ? 'Saved successfully.' : 'Save failed.';
$_SESSION['msg-type'] = $ok ? 'success' : 'danger';
header('Location: ' . BASE_URL . 'admin/news');
exit;
