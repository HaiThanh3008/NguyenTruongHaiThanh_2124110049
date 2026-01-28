<?php
require_once LIB_DIR . '/auth.php';
require_once LIB_DIR . '/invoice.php';

$order_id = (int)($_GET['id'] ?? 0);
if ($order_id <= 0) { http_response_code(404); echo "Không tìm thấy hóa đơn"; exit; }

invoice_auth_or_die($order_id);

$model = new OrderModel();
$order = $model->get($order_id);
if (!$order) { http_response_code(404); echo "Không tìm thấy hóa đơn"; exit; }
$items = $model->items($order_id);

// For older schemas (total_money/unit_price), compute subtotal from items so invoice always shows correct values
$computedSubtotal = 0;
foreach ($items as $it) {
    $computedSubtotal += (float)($it['line_total'] ?? 0);
}
if ($computedSubtotal > 0) {
    $order['subtotal'] = $computedSubtotal;
    if (!isset($order['shipping_fee'])) $order['shipping_fee'] = 0;
    // keep total_money as source of truth if present
    if (isset($order['total_money'])) {
        $order['total'] = (float)$order['total_money'];
    } elseif (!isset($order['total']) || (float)$order['total'] <= 0) {
        $order['total'] = (float)$order['subtotal'] + (float)($order['shipping_fee'] ?? 0);
    }
}

echo invoice_render_html($order, $items, false);
