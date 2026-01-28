<?php
require_once LIB_DIR . '/invoice.php';

$order_id = (int)($_GET['id'] ?? 0);
if ($order_id <= 0) { http_response_code(404); echo "Không tìm thấy"; exit; }
invoice_auth_or_die($order_id);

$model = new OrderModel();
$order = $model->get($order_id);
if (!$order) { http_response_code(404); echo "Không tìm thấy"; exit; }
$items = $model->items($order_id);

// Ensure subtotal/total are consistent for older schemas
$computedSubtotal = 0;
foreach ($items as $it) {
    $computedSubtotal += (float)($it['line_total'] ?? 0);
}
if ($computedSubtotal > 0) {
    $order['subtotal'] = $computedSubtotal;
    if (!isset($order['shipping_fee'])) $order['shipping_fee'] = 0;
    if (isset($order['total_money'])) {
        $order['total'] = (float)$order['total_money'];
    } elseif (!isset($order['total']) || (float)$order['total'] <= 0) {
        $order['total'] = (float)$order['subtotal'] + (float)($order['shipping_fee'] ?? 0);
    }
}

$html = invoice_render_html($order, $items, true);
$pdfPath = invoice_try_generate_pdf($order_id, $html);

if ($pdfPath && file_exists($pdfPath)) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="invoice_'.$order_id.'.pdf"');
    readfile($pdfPath);
    exit;
}

// Fallback: show invoice html with instruction
echo $html;
echo "<div style='max-width:980px;margin:0 auto;padding:16px;color:#b91c1c;font-family:system-ui'>Không xuất được PDF trên máy chủ này. Bạn có thể dùng trình duyệt: Ctrl+P → Save as PDF.</div>";
