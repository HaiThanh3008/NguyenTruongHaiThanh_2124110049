<?php
require_once __DIR__ . '/database/model-order.php';

/**
 * Simple invoice helper:
 * - Render invoice HTML (for screen + for PDF print)
 * - Generate QR URL (VietQR image service)
 * - Try export PDF via headless Chromium (if available)
 * - Send email (mail() with optional attachment)
 */

function order_code(int $order_id): string {
    return '#' . str_pad((string)(100000 + $order_id), 6, '0', STR_PAD_LEFT);
}

function money_vnd($n): string {
    return number_format((int)$n, 0, ',', '.') . 'đ';
}

function invoice_qr_url(array $order): string {
    // If bank config exists, use VietQR image (no key). Otherwise, fallback to a QR of invoice link.
    $bank = defined('BANK_CODE') ? BANK_CODE : '';
    $acc  = defined('BANK_ACCOUNT') ? BANK_ACCOUNT : '';
    $name = defined('BANK_NAME') ? BANK_NAME : '';
    $amount = (int)($order['total'] ?? 0);
    $addInfo = rawurlencode('Thanh toan ' . order_code((int)$order['order_id']));
    if ($bank && $acc) {
        $url = "https://img.vietqr.io/image/{$bank}-{$acc}-compact2.png?amount={$amount}&addInfo={$addInfo}";
        if ($name) $url .= "&accountName=" . rawurlencode($name);
        return $url;
    }
    // fallback: Google chart QR of invoice URL
    $invoiceUrl = BASE_URL . 'invoice?id=' . (int)$order['order_id'] . '&t=' . invoice_token((int)$order['order_id']);
    return 'https://chart.googleapis.com/chart?chs=220x220&cht=qr&chl=' . rawurlencode($invoiceUrl);
}

function invoice_token(int $order_id): string {
    $secret = defined('INVOICE_SECRET') ? INVOICE_SECRET : 'change-me';
    return hash('sha256', $order_id . '|' . $secret);
}

function invoice_auth_or_die(int $order_id): void {
    $t = (string)($_GET['t'] ?? '');
    if ($t === '' || !hash_equals(invoice_token($order_id), $t)) {
        http_response_code(403);
        echo "Không có quyền truy cập hóa đơn.";
        exit;
    }
}

function invoice_render_html(array $order, array $items, bool $for_pdf=false): string {
    $code = order_code((int)$order['order_id']);
    $qr = invoice_qr_url($order);
    $created = $order['created_at'] ?? '';
    $ship = (int)($order['shipping_fee'] ?? 0);
    $subtotal = (int)($order['subtotal'] ?? 0);
    $total = (int)($order['total'] ?? 0);

    ob_start();
    ?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Hóa đơn <?= htmlspecialchars($code) ?></title>
  <style>
    :root{--bg:#fff;--text:#0f172a;--muted:#64748b;--line:#e5e7eb;--card:#ffffff;}
    *{box-sizing:border-box}
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial;color:var(--text);background:var(--bg)}
    .wrap{max-width:980px;margin:0 auto;padding:24px}
    .top{display:flex;align-items:flex-start;justify-content:space-between;gap:16px}
    .brand{font-size:22px;font-weight:800;letter-spacing:.2px}
    .small{color:var(--muted);font-size:13px;line-height:1.5}
    .card{border:1px solid var(--line);background:var(--card);padding:18px}
    .grid{display:grid;grid-template-columns:1.4fr .9fr;gap:16px;margin-top:16px}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px 8px;border-bottom:1px solid var(--line);text-align:left;font-size:14px}
    th{font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.06em}
    .right{text-align:right}
    .total{font-size:18px;font-weight:800}
    .btns{display:flex;gap:10px;flex-wrap:wrap;margin-top:14px}
    a.btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border:1px solid var(--line);text-decoration:none;color:var(--text);font-weight:700}
    a.primary{background:#111827;color:#fff;border-color:#111827}
    .qr{width:180px;height:180px;border:1px solid var(--line);display:block}
  </style>
</head>
<body>
<div class="wrap">
  <div class="top">
    <div>
      <div class="brand"><?= htmlspecialchars(defined('SITE_NAME')?SITE_NAME:'MyShop') ?></div>
      <div class="small">Hóa đơn: <b><?= htmlspecialchars($code) ?></b><br>Ngày: <?= htmlspecialchars($created) ?></div>
    </div>
    <div class="small" style="text-align:right">
      <b>Khách hàng</b><br>
      <?= htmlspecialchars($order['full_name'] ?? '') ?><br>
      <?= htmlspecialchars($order['phone'] ?? '') ?><br>
      <?= htmlspecialchars($order['email'] ?? '') ?>
    </div>
  </div>

  <div class="grid">
    <div class="card">
      <h3 style="margin:0 0 10px 0">Chi tiết đơn hàng</h3>
      <table>
        <thead>
          <tr>
            <th>Sản phẩm</th>
            <th class="right">Giá</th>
            <th class="right">SL</th>
            <th class="right">Thành tiền</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($items as $it): ?>
            <tr>
              <td><?= htmlspecialchars($it['product_name']) ?></td>
              <td class="right"><?= money_vnd($it['price']) ?></td>
              <td class="right"><?= (int)$it['quantity'] ?></td>
              <td class="right"><?= money_vnd($it['line_total']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <div style="display:flex;justify-content:flex-end;margin-top:12px">
        <div style="min-width:320px">
          <div style="display:flex;justify-content:space-between;padding:6px 0"><span class="small">Tạm tính</span><b><?= money_vnd($subtotal) ?></b></div>
          <div style="display:flex;justify-content:space-between;padding:6px 0"><span class="small">Phí vận chuyển</span><b><?= money_vnd($ship) ?></b></div>
          <div style="height:1px;background:var(--line);margin:8px 0"></div>
          <div style="display:flex;justify-content:space-between;padding:6px 0"><span class="small">Tổng cộng</span><span class="total"><?= money_vnd($total) ?></span></div>
        </div>
      </div>
    </div>

    <div class="card">
      <h3 style="margin:0 0 10px 0">Thanh toán (QR)</h3>
      <div class="small" style="margin-bottom:10px">
        Quét QR để thanh toán (chuyển khoản). Nội dung: <b><?= htmlspecialchars($code) ?></b>
      </div>
      <img class="qr" src="<?= htmlspecialchars($qr) ?>" alt="QR thanh toán">
      <div class="small" style="margin-top:10px">
        Trạng thái: <b><?= htmlspecialchars($order['status'] ?? '') ?></b><br>
        Thanh toán: <b><?= htmlspecialchars($order['payment_status'] ?? '') ?></b>
      </div>

      <?php if(!$for_pdf): ?>
      <div class="btns">
        <a class="btn primary" href="<?= BASE_URL ?>invoice/pdf?id=<?= (int)$order['order_id'] ?>&t=<?= invoice_token((int)$order['order_id']) ?>">Tải PDF</a>
        <a class="btn" href="<?= BASE_URL ?>product">Tiếp tục mua hàng</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
    <?php
    return ob_get_clean();
}

function invoice_try_generate_pdf(int $order_id, string $html): ?string {
    $outDir = rtrim(UPLOAD_DIR, '/\\') . '/invoices';
    if (!is_dir($outDir)) @mkdir($outDir, 0777, true);
    $pdfPath = $outDir . '/invoice_' . $order_id . '.pdf';

    // Use Chromium headless if available
    $chromium = defined('CHROMIUM_PATH') ? CHROMIUM_PATH : 'chromium';
    $tmpHtml = $outDir . '/invoice_' . $order_id . '.html';
    file_put_contents($tmpHtml, $html);

    $cmd = escapeshellcmd($chromium) . " --headless --disable-gpu --no-sandbox --print-to-pdf=" . escapeshellarg($pdfPath) . " " . escapeshellarg("file://".$tmpHtml);
    @shell_exec($cmd);

    if (file_exists($pdfPath) && filesize($pdfPath) > 2000) {
        @unlink($tmpHtml);
        return $pdfPath;
    }
    // fallback: keep html, no pdf
    return null;
}

function mail_send_with_attachment(string $to, string $subject, string $html, ?string $attachPath=null): bool {
    $from = defined('MAIL_FROM') ? MAIL_FROM : 'no-reply@example.com';
    $fromName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : (defined('SITE_NAME') ? SITE_NAME : 'MyShop');

    $boundary = md5(uniqid((string)time(), true));
    $headers = "From: {$fromName} <{$from}>\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"{$boundary}\"\r\n";

    $body = "--{$boundary}\r\n";
    $body .= "Content-Type: text/html; charset=\"UTF-8\"\r\n";
    $body .= "Content-Transfer-Encoding: 8bit\r\n\r\n";
    $body .= $html . "\r\n";

    if ($attachPath && file_exists($attachPath)) {
        $filename = basename($attachPath);
        $data = chunk_split(base64_encode(file_get_contents($attachPath)));
        $body .= "--{$boundary}\r\n";
        $body .= "Content-Type: application/pdf; name=\"{$filename}\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= "Content-Disposition: attachment; filename=\"{$filename}\"\r\n\r\n";
        $body .= $data . "\r\n";
    }
    $body .= "--{$boundary}--";

    return @mail($to, "=?UTF-8?B?".base64_encode($subject)."?=", $body, $headers);
}
