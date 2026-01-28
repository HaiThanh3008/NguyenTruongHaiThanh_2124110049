<?php
require_once dirname(__DIR__, 2) . '/config.php';
require_once __DIR__ . '/database.php';

/**
 * Order model (PDO)
 * Compatibility layer: supports both schemas
 * - New schema: full_name, email, shipping_fee, payment_method, payment_status, subtotal, total
 * - Old/simple schema: fullname, total_money (no email/shipping/payment fields)
 */
class OrderModel {
    private PDO $db;
    private array $colsCache = [];

    public function __construct() {
        $this->db = db();
    }

    private function columns(string $table): array {
        if (isset($this->colsCache[$table])) return $this->colsCache[$table];
        try {
            $stmt = $this->db->query("DESCRIBE {$table}");
            $cols = [];
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $cols[] = (string)$r['Field'];
            }
            $this->colsCache[$table] = $cols;
            return $cols;
        } catch (Throwable $e) {
            $this->colsCache[$table] = [];
            return [];
        }
    }

    private function hasCol(string $table, string $col): bool {
        return in_array($col, $this->columns($table), true);
    }

    public function create(array $order, array $items): int {
        $table = 'haithanh_orders';
        $cols = $this->columns($table);

        // Map fields based on existing columns
        $data = [];

        if ($this->hasCol($table, 'user_id'))      $data['user_id'] = $order['user_id'] ?? null;

        // full_name vs fullname
        if ($this->hasCol($table, 'full_name'))    $data['full_name'] = (string)($order['full_name'] ?? $order['fullname'] ?? '');
        if ($this->hasCol($table, 'fullname'))     $data['fullname']  = (string)($order['full_name'] ?? $order['fullname'] ?? '');

        if ($this->hasCol($table, 'email'))        $data['email'] = $order['email'] ?? null;
        if ($this->hasCol($table, 'phone'))        $data['phone'] = (string)($order['phone'] ?? '');
        if ($this->hasCol($table, 'address'))      $data['address'] = (string)($order['address'] ?? '');
        if ($this->hasCol($table, 'note'))         $data['note'] = $order['note'] ?? null;

        // shipping/payment (optional)
        if ($this->hasCol($table, 'shipping_method')) $data['shipping_method'] = $order['shipping_method'] ?? 'standard';
        if ($this->hasCol($table, 'shipping_fee'))    $data['shipping_fee'] = (int)($order['shipping_fee'] ?? 0);

        if ($this->hasCol($table, 'payment_method'))  $data['payment_method'] = $order['payment_method'] ?? 'cod';
        if ($this->hasCol($table, 'payment_status'))  $data['payment_status'] = $order['payment_status'] ?? 'unpaid';

        if ($this->hasCol($table, 'status'))          $data['status'] = $order['status'] ?? 'pending';

        // totals
        if ($this->hasCol($table, 'subtotal'))     $data['subtotal'] = (int)($order['subtotal'] ?? 0);
        if ($this->hasCol($table, 'total'))        $data['total'] = (int)($order['total'] ?? ($order['subtotal'] ?? 0));
        if ($this->hasCol($table, 'total_money'))  $data['total_money'] = (int)($order['total'] ?? ($order['subtotal'] ?? 0));

        // Ensure at least one name field exists
        if (empty($data['full_name'] ?? '') && empty($data['fullname'] ?? '')) {
            // avoid SQL errors for NOT NULL name
            if ($this->hasCol($table, 'full_name')) $data['full_name'] = 'Khách hàng';
            if ($this->hasCol($table, 'fullname'))  $data['fullname']  = 'Khách hàng';
        }

        // Build dynamic INSERT
        $fields = array_keys($data);
        $placeholders = array_map(fn($f)=>":{$f}", $fields);
        $sql = "INSERT INTO {$table} (" . implode(',', $fields) . ") VALUES (" . implode(',', $placeholders) . ")";
        $stmt = $this->db->prepare($sql);

        $params = [];
        foreach ($data as $k=>$v) $params[":{$k}"] = $v;
        $stmt->execute($params);

        $order_id = (int)$this->db->lastInsertId();

        // Insert items (best-effort depending on columns)
        $itTable = 'haithanh_order_items';
        if (!empty($this->columns($itTable))) {
            $itCols = $this->columns($itTable);

            // Support multiple schemas:
            // - New schema: product_name, price, line_total
            // - Current DB in your dump: unit_price (no product_name, no line_total)
            $fieldMap = [];
            if (in_array('order_id', $itCols, true))      $fieldMap['order_id'] = 'order_id';
            if (in_array('product_id', $itCols, true))    $fieldMap['product_id'] = 'product_id';
            if (in_array('product_name', $itCols, true))  $fieldMap['product_name'] = 'product_name';
            if (in_array('price', $itCols, true))         $fieldMap['price'] = 'price';
            if (in_array('unit_price', $itCols, true))    $fieldMap['unit_price'] = 'price';
            if (in_array('quantity', $itCols, true))      $fieldMap['quantity'] = 'quantity';
            if (in_array('line_total', $itCols, true))    $fieldMap['line_total'] = 'line_total';
            if (in_array('total', $itCols, true))         $fieldMap['total'] = 'line_total'; // compat if column named total

            $insFields = array_keys($fieldMap);
            $insPh = array_map(fn($f)=>":{$f}", $insFields);
            $sqlItem = "INSERT INTO {$itTable} (" . implode(',', $insFields) . ") VALUES (" . implode(',', $insPh) . ")";
            $stmtItem = $this->db->prepare($sqlItem);

            foreach ($items as $it) {
                $row = [];
                foreach ($fieldMap as $col=>$src) {
                    if ($col === 'order_id') { $row[$col] = $order_id; continue; }

                    // line_total might not exist in DB, but if it does we compute it
                    if ($src === 'line_total') {
                        $price = (float)($it['price'] ?? 0);
                        $qty   = (int)($it['quantity'] ?? 1);
                        $row[$col] = (float)($it['total'] ?? ($price * $qty));
                        continue;
                    }

                    // unit_price column expects the unit price
                    if ($col === 'unit_price') {
                        $row[$col] = (float)($it['price'] ?? 0);
                        continue;
                    }

                    $row[$col] = $it[$src] ?? null;
                }
                $p=[];
                foreach ($row as $k=>$v) $p[":{$k}"] = $v;
                $stmtItem->execute($p);
            }
        }

        return $order_id;
    }

    public function get(int $order_id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM haithanh_orders WHERE order_id = :id");
        $stmt->execute([':id'=>$order_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        // Normalize fields so the rest of the website can rely on consistent keys
        if (!isset($row['full_name']) || $row['full_name'] === null || $row['full_name'] === '') {
            $row['full_name'] = $row['fullname'] ?? '';
        }
        // total/subtotal/shipping_fee are used by invoice, but older schema stores total_money
        if (!isset($row['total'])) {
            $row['total'] = (float)($row['total_money'] ?? 0);
        }
        if (!isset($row['subtotal'])) {
            $row['subtotal'] = (float)($row['total_money'] ?? 0);
        }
        if (!isset($row['shipping_fee'])) {
            $row['shipping_fee'] = 0;
        }
        if (!isset($row['payment_status'])) {
            $row['payment_status'] = '';
        }
        if (!isset($row['email'])) {
            $row['email'] = '';
        }

        return $row;
    }

    public function items(int $order_id): array {
        // Normalize items to always have: product_name, price, quantity, line_total
        // Your current schema has: product_id, quantity, unit_price
        $sql = "
            SELECT
                oi.*, 
                p.product_name,
                p.price AS product_price
            FROM haithanh_order_items oi
            LEFT JOIN haithanh_products p ON p.product_id = oi.product_id
            WHERE oi.order_id = :id
            ORDER BY oi.order_item_id ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id'=>$order_id]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        foreach ($rows as &$r) {
            $qty = (int)($r['quantity'] ?? 1);
            $unit = (float)($r['unit_price'] ?? 0);
            $fallback = (float)($r['product_price'] ?? 0);
            $price = $unit > 0 ? $unit : $fallback;

            $r['product_name'] = $r['product_name'] ?? ('#' . (int)($r['product_id'] ?? 0));
            $r['price'] = $price;
            $r['line_total'] = $price * $qty;
        }
        unset($r);

        return $rows;
    }

    public function list(int $limit=50, int $offset=0): array {
        $stmt = $this->db->prepare("SELECT * FROM haithanh_orders ORDER BY order_id DESC LIMIT :lim OFFSET :off");
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':off', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

        // Normalize to consistent keys used by admin pages
        foreach ($rows as &$r) {
            if (!isset($r['full_name']) || $r['full_name'] === null || $r['full_name'] === '') {
                $r['full_name'] = $r['fullname'] ?? '';
            }
            if (!isset($r['total'])) {
                $r['total'] = (float)($r['total_money'] ?? 0);
            }
            if (!isset($r['payment_status'])) {
                $r['payment_status'] = '';
            }
            if (!isset($r['status'])) {
                $r['status'] = '';
            }
            if (!isset($r['created_at'])) {
                $r['created_at'] = '';
            }
        }
        unset($r);

        return $rows;
    }

    public function updateStatus(int $order_id, string $status, ?string $payment_status=null): bool {
        $table='haithanh_orders';
        $sets=[];
        $params=[':id'=>$order_id];

        if ($this->hasCol($table, 'status')) { $sets[]="status=:st"; $params[':st']=$status; }
        if ($payment_status!==null && $this->hasCol($table, 'payment_status')) { $sets[]="payment_status=:ps"; $params[':ps']=$payment_status; }

        if (!$sets) return false;
        $sql="UPDATE {$table} SET ".implode(',',$sets)." WHERE order_id=:id";
        $stmt=$this->db->prepare($sql);
        return $stmt->execute($params);
    }
}
