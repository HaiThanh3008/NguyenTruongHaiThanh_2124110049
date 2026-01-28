 <?php
require_once LIB_DIR . '/database/model-category.php';

$categoryModel = new CategoryModel();
$categories = $categoryModel->getAll();
?>
<?php if($categories): ?>
<div class="mod-category">
  <h3>Danh mục xe</h3>
  <ul>
    <?php foreach($categories as $c): ?>
      <li>
        <a href="<?php echo BASE_URL . 'product?cat=' . (int)$c['cat_id']; ?>">
          <?php echo htmlspecialchars($c['cat_name']); ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
<?php else : ?>
  <p style="color:var(--muted);margin:0">Chưa có danh mục.</p>
<?php endif ;?>