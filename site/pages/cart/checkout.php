<?php
require_once LIB_DIR . '/cart.php';
require_once LIB_DIR . '/auth.php';
require_once LIB_DIR . '/database/model-order.php';
require_once LIB_DIR . '/invoice.php';

// Bắt buộc đăng nhập mới được thanh toán
if (!is_logged_in()) {
    $_SESSION['redirect_after_login'] = BASE_URL . 'checkout';
}
require_login(BASE_URL . 'user/login');

$cart = cart_get();
if (empty($cart)) {
    header('Location: ' . BASE_URL . 'cart');
    exit;
}

$totals = cart_totals();
$err = '';
$ok  = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim((string)($_POST['fullname'] ?? ''));
    $email    = trim((string)($_POST['email'] ?? ''));
    $phone    = trim((string)($_POST['phone'] ?? ''));
    $address  = trim((string)($_POST['address'] ?? ''));
    $note     = trim((string)($_POST['note'] ?? ''));
    $payment  = trim((string)($_POST['payment_method'] ?? 'cod')); // cod | bank

    // allow email from profile OR input at checkout
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $err = 'Email không hợp lệ.';
    } elseif ($fullname === '' || $phone === '' || $address === '') {
        $err = 'Vui lòng nhập đầy đủ Họ tên, Số điện thoại, Địa chỉ.';
    } else {
        $user = $_SESSION['user'] ?? [];
        $profileEmail = (string)($user['email'] ?? ($user['user_email'] ?? ''));
        if ($email === '') $email = $profileEmail; // option 1 fallback
        $orderModel = new OrderModel();

        $orderData = [
            'user_id' => $user['user_id'] ?? null,
            'full_name' => $fullname,
            // option 2: email nhập lúc checkout (nếu có). option 1: lấy từ profile nếu bỏ trống
            'email' => ($email !== '' ? $email : null),
            'phone' => $phone,
            'address' => $address,
            'note' => $note,
            'shipping_method' => 'standard',
            'shipping_fee' => 50000,
            'payment_method' => $payment,
            'payment_status' => ($payment === 'bank') ? 'unpaid' : 'unpaid',
            'status' => 'pending',
            'subtotal' => $totals['total'],
            'total' => $totals['total'] + 50000,
        ];

        // map cart items (support current cart structure from lib/cart.php)
        $items = [];
        foreach ($cart as $it) {
            $pid   = (int)($it['product_id'] ?? $it['id'] ?? 0);
            $name  = (string)($it['product_name'] ?? $it['name'] ?? 'Sản phẩm');
            $price = (int)($it['price'] ?? 0);
            $qty   = (int)($it['quantity'] ?? $it['qty'] ?? 1);
            $line  = (int)($it['total'] ?? ($price * $qty));

            $items[] = [
                'product_id'   => $pid,
                'product_name' => $name,
                'price'        => $price,
                'quantity'     => $qty,
                'total'        => $line,
            ];
        }
$order_id = $orderModel->create($orderData, $items);

        // generate invoice html
        $order = $orderModel->get($order_id);
        $orderItems = $orderModel->items($order_id);
        $html = invoice_render_html($order, $orderItems, false);

        // try export PDF (optional)
        $pdfPath = invoice_try_generate_pdf($order_id, invoice_render_html($order, $orderItems, true));

        // send email (if has email)
        $to = (string)($order['email'] ?? '');
        if ($to !== '') {
            $mailHtml = "<p>Cảm ơn bạn đã đặt hàng. Mã đơn: <b>".htmlspecialchars(order_code($order_id))."</b></p>"
                      . "<p>Bạn có thể xem hóa đơn tại: <a href='".BASE_URL."invoice?id={$order_id}&t=".invoice_token($order_id)."'>Xem hóa đơn</a></p>";
            if ($pdfPath) $mailHtml .= "<p>Hóa đơn PDF được đính kèm trong email.</p>";
            @mail_send_with_attachment($to, "Hóa đơn ".order_code($order_id), $mailHtml, $pdfPath);
        }

        cart_clear();
        header("Location: " . BASE_URL . "invoice?id={$order_id}&t=" . invoice_token($order_id));
        exit;
    }
}

$title = 'Thanh toán';
ob_start();
?>

<section class="container" style="max-width:1100px;margin:0 auto;padding:18px">
  <h2 style="margin:8px 0 16px 0">Thanh toán</h2>

  <?php if ($err): ?>
    <div class="alert" style="padding:12px;border:1px solid #e5e7eb;background:#fff;color:#b91c1c;margin-bottom:12px">
      <?= htmlspecialchars($err) ?>
    </div>
  <?php endif; ?>

  <div style="display:grid;grid-template-columns:1.35fr .8fr;gap:16px;align-items:start">
    <form method="post" class="card" style="border:1px solid #e5e7eb;background:#fff;padding:18px">
      <h3 style="margin:0 0 12px 0">Thông tin nhận hàng</h3>

      <label class="small" style="display:block;margin:10px 0 6px;color:#64748b">Họ tên</label>
      <input name="fullname" value="<?= htmlspecialchars($_POST['fullname'] ?? ($_SESSION['user']['full_name'] ?? '')) ?>" style="width:100%;padding:10px;border:1px solid #e5e7eb" required>

      <label class="small" style="display:block;margin:10px 0 6px;color:#64748b">Email (tuỳ chọn)</label>
      <input name="email" type="email" value="<?= htmlspecialchars($_POST['email'] ?? ($_SESSION['user']['email'] ?? '')) ?>" style="width:100%;padding:10px;border:1px solid #e5e7eb" placeholder="name@example.com">

      <label class="small" style="display:block;margin:10px 0 6px;color:#64748b">Số điện thoại</label>
      <input name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" style="width:100%;padding:10px;border:1px solid #e5e7eb" required>

      <label class="small" style="display:block;margin:10px 0 6px;color:#64748b">Địa chỉ</label>
      <input name="address" value="<?= htmlspecialchars($_POST['address'] ?? '') ?>" style="width:100%;padding:10px;border:1px solid #e5e7eb" required>

      <label class="small" style="display:block;margin:10px 0 6px;color:#64748b">Ghi chú (tuỳ chọn)</label>
      <textarea name="note" rows="4" style="width:100%;padding:10px;border:1px solid #e5e7eb"><?= htmlspecialchars($_POST['note'] ?? '') ?></textarea>

      <label class="small" style="display:block;margin:10px 0 6px;color:#64748b">Phương thức thanh toán</label>
      <select name="payment_method" style="width:100%;padding:10px;border:1px solid #e5e7eb">
        <option value="cod">COD (nhận hàng trả tiền)</option>
        <option value="bank">Chuyển khoản (QR)</option>
      </select>

      <div style="display:flex;gap:10px;margin-top:14px">
        <button type="submit" style="padding:10px 14px;border:1px solid #111827;background:#111827;color:#fff;font-weight:700">Xác nhận đặt hàng</button>
        <a href="<?= BASE_URL ?>cart" style="padding:10px 14px;border:1px solid #e5e7eb;text-decoration:none;color:#111827;font-weight:700">Quay lại giỏ</a>
      </div>
    </form>

    <div class="card" style="border:1px solid #e5e7eb;background:#fff;padding:18px">
      <h3 style="margin:0 0 12px 0">Tóm tắt đơn hàng</h3>

      <div style="display:flex;justify-content:space-between;padding:8px 0">
        <span style="color:#64748b">Tạm tính</span>
        <b><?= number_format($totals['total'], 0, ',', '.') ?>đ</b>
      </div>
      <div style="display:flex;justify-content:space-between;padding:8px 0">
        <span style="color:#64748b">Phí vận chuyển</span>
        <b><?= number_format(50000, 0, ',', '.') ?>đ</b>
      </div>
      <div style="height:1px;background:#e5e7eb;margin:10px 0"></div>
      <div style="display:flex;justify-content:space-between;padding:8px 0">
        <span style="color:#64748b">Tổng cộng</span>
        <b style="font-size:18px"><?= number_format($totals['total']+50000, 0, ',', '.') ?>đ</b>
      </div>

      <div style="color:#64748b;font-size:13px;line-height:1.5;margin-top:12px">
        * Sau khi đặt hàng, hệ thống sẽ tạo hóa đơn + QR và gửi về email (nếu tài khoản có email).
      </div>
    </div>
  </div>
</section>

<?php
$content = ob_get_clean();
include SITE_DIR . '/layouts/layout-full.php';
