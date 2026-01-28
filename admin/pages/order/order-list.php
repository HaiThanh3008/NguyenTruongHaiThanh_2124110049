<?php
require_once LIB_DIR . '/auth.php';
require_once LIB_DIR . '/database/model-order.php';
require_once LIB_DIR . '/invoice.php';

require_login(BASE_URL . 'user/login');
if (($_SESSION['user']['user_type'] ?? '') !== 'admin') {
  header("Location: " . BASE_URL);
  exit;
}

$model = new OrderModel();
$orders = $model->list(200, 0);

$title = 'Quản lý đơn hàng';
ob_start();
?>
<div class="container-fluid">
  <h1 class="h3 mb-3">Đơn hàng</h1>

  <div class="card">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped mb-0">
          <thead>
            <tr>
              <th>Mã</th>
              <th>Khách</th>
              <th>Điện thoại</th>
              <th>Tổng</th>
              <th>Trạng thái</th>
              <th>Thanh toán</th>
              <th>Ngày</th>
              <th class="text-end">Thao tác</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach($orders as $o): $oid=(int)$o['order_id']; ?>
            <tr>
              <td><b><?= htmlspecialchars(order_code($oid)) ?></b></td>
              <td><?= htmlspecialchars($o['full_name']) ?></td>
              <td><?= htmlspecialchars($o['phone']) ?></td>
              <td><?= money_vnd($o['total']) ?></td>
              <td><?= htmlspecialchars($o['status']) ?></td>
              <td><?= htmlspecialchars($o['payment_status']) ?></td>
              <td><?= htmlspecialchars($o['created_at']) ?></td>
              <td class="text-end">
                <a class="btn btn-sm btn-primary" href="<?= BASE_URL ?>admin/order/detail?id=<?= $oid ?>">Xem</a>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php
$content = ob_get_clean();
include ADMIN_DIR . '/layouts/layout1.php';
