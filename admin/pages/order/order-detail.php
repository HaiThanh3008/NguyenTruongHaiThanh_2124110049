<?php
require_once LIB_DIR . '/auth.php';
require_once LIB_DIR . '/database/model-order.php';
require_once LIB_DIR . '/invoice.php';

require_login(BASE_URL . 'user/login');
if (($_SESSION['user']['user_type'] ?? '') !== 'admin') {
  header("Location: " . BASE_URL);
  exit;
}

$id = (int)($_GET['id'] ?? 0);
$model = new OrderModel();
$order = $model->get($id);
if(!$order){ http_response_code(404); echo "Không tìm thấy"; exit; }
$items = $model->items($id);

if($_SERVER['REQUEST_METHOD']==='POST'){
  $status = (string)($_POST['status'] ?? 'pending');
  $pay    = (string)($_POST['payment_status'] ?? 'unpaid');
  $model->updateStatus($id, $status, $pay);
  header("Location: " . BASE_URL . "admin/order/detail?id=".$id);
  exit;
}

$title = 'Chi tiết đơn hàng';
ob_start();
?>
<div class="container-fluid">
  <div class="d-flex align-items-center justify-content-between mb-3">
    <h1 class="h3 mb-0">Chi tiết <?= htmlspecialchars(order_code($id)) ?></h1>
    <a class="btn btn-outline-secondary" target="_blank" href="<?= BASE_URL ?>invoice?id=<?= $id ?>&t=<?= invoice_token($id) ?>">Xem hóa đơn</a>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Sản phẩm</h5>
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Tên</th>
                  <th class="text-end">Giá</th>
                  <th class="text-end">SL</th>
                  <th class="text-end">Thành tiền</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach($items as $it): ?>
                  <tr>
                    <td><?= htmlspecialchars($it['product_name']) ?></td>
                    <td class="text-end"><?= money_vnd($it['price']) ?></td>
                    <td class="text-end"><?= (int)$it['quantity'] ?></td>
                    <td class="text-end"><?= money_vnd($it['line_total']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="mt-3 text-end">
            <div>Tạm tính: <b><?= money_vnd($order['subtotal']) ?></b></div>
            <div>Ship: <b><?= money_vnd($order['shipping_fee']) ?></b></div>
            <div style="font-size:18px">Tổng: <b><?= money_vnd($order['total']) ?></b></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Thông tin đơn</h5>
          <div><b>Khách:</b> <?= htmlspecialchars($order['full_name']) ?></div>
          <div><b>Phone:</b> <?= htmlspecialchars($order['phone']) ?></div>
          <div><b>Email:</b> <?= htmlspecialchars($order['email']) ?></div>
          <div><b>Địa chỉ:</b> <?= htmlspecialchars($order['address']) ?></div>
          <div><b>Ghi chú:</b> <?= nl2br(htmlspecialchars($order['note'] ?? '')) ?></div>
          <div><b>Ngày:</b> <?= htmlspecialchars($order['created_at']) ?></div>

          <hr>
          <form method="post">
            <div class="mb-2">
              <label class="form-label">Trạng thái</label>
              <select name="status" class="form-select">
                <?php foreach(['pending'=>'Chờ xác nhận','processing'=>'Đang xử lý','shipping'=>'Đang giao','completed'=>'Hoàn tất','cancelled'=>'Hủy'] as $k=>$v): ?>
                  <option value="<?= $k ?>" <?= ($order['status']===$k?'selected':'') ?>><?= $v ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Thanh toán</label>
              <select name="payment_status" class="form-select">
                <?php foreach(['unpaid'=>'Chưa thanh toán','paid'=>'Đã thanh toán'] as $k=>$v): ?>
                  <option value="<?= $k ?>" <?= ($order['payment_status']===$k?'selected':'') ?>><?= $v ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <button class="btn btn-primary" type="submit">Cập nhật</button>
          </form>
        </div>
      </div>
    </div>
  </div>

</div>
<?php
$content = ob_get_clean();
include ADMIN_DIR . '/layouts/layout1.php';
