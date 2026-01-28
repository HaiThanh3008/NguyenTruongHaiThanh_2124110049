<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_admin();

$title = "Dashboard";
ob_start();
?>
<div class="card">
  <div class="card-body">
    <h3>Dashboard</h3>
    <p>Xin chào, bạn đang ở trang quản trị.</p>
  </div>
</div>
<?php
$content = ob_get_clean();
require ADMIN_LAYOUTS_DIR . 'layout1.php';
