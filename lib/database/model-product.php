<?php
// File: lib/database/model-product.php

// Gọi file kết nối CSDL (db.php)
require_once LIB_DIR . '/database/db.php'; 

class  ProductModel
{
    private $conn;
    private array $columnCache = [];

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /**
     * Check whether a column exists in haithanh_products.
     * This keeps Admin Add/Edit working even if your DB schema is missing
     * optional columns like launch_date or sale_price.
     */
    private function hasColumn(string $column): bool
    {
        if (array_key_exists($column, $this->columnCache)) {
            return (bool)$this->columnCache[$column];
        }

        // Tên bảng cố định, không lấy từ user => an toàn
        $table = 'haithanh_products';
        $col = $this->conn->real_escape_string($column);

        $sql = "SHOW COLUMNS FROM `$table` LIKE '$col'";
        $res = $this->conn->query($sql);
        $ok = ($res && $res->num_rows > 0);

        $this->columnCache[$column] = $ok;
        return $ok;
    }

    /**
     * Increase view count by 1 (used when a user opens product detail).
     */
    public function incrementView(int $product_id): bool
    {
        if (!$this->hasColumn('view')) return false;

        $sql = "UPDATE haithanh_products SET view = COALESCE(view, 0) + 1 WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $product_id);
        return (bool)$stmt->execute();
    }

    /**
     * New products: order by updated_at desc (fallback to created_at).
     */
    public function getNewProducts(array $filters = [], int $status = 1, int $trash = 0, int $limit = LIMIT): array
    {
        $orderCol = $this->hasColumn('updated_at') ? 'updated_at' : 'created_at';

        $sql = "SELECT * FROM haithanh_products WHERE trash = ? AND status = ? ";
        $types = 'ii';
        $params = [$trash, $status];

        if (!empty($filters['cat_id'])) {
            $sql .= "AND cat_id = ? ";
            $types .= 'i';
            $params[] = (int)$filters['cat_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= "AND product_name LIKE ? ";
            $types .= 's';
            $params[] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY `$orderCol` DESC LIMIT ? ";
        $types .= 'i';
        $params[] = (int)$limit;

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Hot products (no orders yet): score = view*0.8 + bonus for recently updated.
     */
    public function getHotProducts(array $filters = [], int $status = 1, int $trash = 0, int $limit = LIMIT): array
    {
        $dateCol = $this->hasColumn('updated_at') ? 'updated_at' : 'created_at';
        $hasView = $this->hasColumn('view');

        $sql = "SELECT *, ";
        if ($hasView) {
            $sql .= "(COALESCE(view,0) * 0.8 + (CASE WHEN `$dateCol` >= DATE_SUB(NOW(), INTERVAL 14 DAY) THEN 200 ELSE 0 END)) AS hot_score ";
        } else {
            $sql .= "(CASE WHEN `$dateCol` >= DATE_SUB(NOW(), INTERVAL 14 DAY) THEN 200 ELSE 0 END) AS hot_score ";
        }
        $sql .= "FROM haithanh_products WHERE trash = ? AND status = ? ";

        $types = 'ii';
        $params = [$trash, $status];

        if (!empty($filters['cat_id'])) {
            $sql .= "AND cat_id = ? ";
            $types .= 'i';
            $params[] = (int)$filters['cat_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= "AND product_name LIKE ? ";
            $types .= 's';
            $params[] = '%' . $filters['search'] . '%';
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $sql .= "AND price >= ? ";
            $types .= 'd';
            $params[] = (float)$filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $sql .= "AND price <= ? ";
            $types .= 'd';
            $params[] = (float)$filters['max_price'];
        }

        $sql .= " ORDER BY hot_score DESC, `$dateCol` DESC LIMIT ? ";
        $types .= 'i';
        $params[] = (int)$limit;

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Lấy sản phẩm theo ID (dùng cho Admin: Edit/Remove)
     */
    public function getById(int $product_id): ?array
    {
        $sql = "SELECT * FROM haithanh_products WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $product_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    /**
     * Thêm sản phẩm (Admin)
     */
    public function create(array $data): bool
    {
        $cols = [
            'product_name',
            'alias',
            'cat_id',
            'brand_id',
            'detail',
            'price',
        ];
        $vals = [];
        $types = '';

        // Required
        $vals[] = (string)($data['product_name'] ?? ''); $types .= 's';
        $vals[] = (string)($data['alias'] ?? '');        $types .= 's';
        $vals[] = (int)($data['cat_id'] ?? 0);           $types .= 'i';
        $vals[] = (int)($data['brand_id'] ?? 0);         $types .= 'i';
        $vals[] = (string)($data['detail'] ?? '');       $types .= 's';
        $vals[] = (float)($data['price'] ?? 0);          $types .= 'd';

        // Optional columns
        if ($this->hasColumn('sale_price')) {
            $cols[] = 'sale_price';
            $sale = (isset($data['sale_price']) && $data['sale_price'] !== '') ? (float)$data['sale_price'] : null;
            $vals[] = $sale;
            $types .= 'd';
        }

        if ($this->hasColumn('launch_date')) {
            $cols[] = 'launch_date';
            $vals[] = (string)($data['launch_date'] ?? '');
            $types .= 's';
        }

        if ($this->hasColumn('image')) {
            $cols[] = 'image';
            $vals[] = (string)($data['image'] ?? '');
            $types .= 's';
        }

        if ($this->hasColumn('tag')) {
            $cols[] = 'tag';
            $vals[] = (string)($data['tag'] ?? '');
            $types .= 's';
        }

        $cols[] = 'status';
        $vals[] = (int)($data['status'] ?? 1);
        $types .= 'i';

        $cols[] = 'trash';
        $vals[] = 0;
        $types .= 'i';

        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
        $sql = "INSERT INTO haithanh_products (" . implode(', ', $cols) . ") VALUES ($placeholders)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$vals);
        return (bool)$stmt->execute();
    }

    /**
     * Cập nhật sản phẩm (Admin)
     */
    public function update(int $product_id, array $data): bool
    {
        $sets = [];
        $vals = [];
        $types = '';

        $sets[] = 'product_name = ?';
        $vals[] = (string)($data['product_name'] ?? '');
        $types .= 's';

        $sets[] = 'alias = ?';
        $vals[] = (string)($data['alias'] ?? '');
        $types .= 's';

        $sets[] = 'cat_id = ?';
        $vals[] = (int)($data['cat_id'] ?? 0);
        $types .= 'i';

        $sets[] = 'brand_id = ?';
        $vals[] = (int)($data['brand_id'] ?? 0);
        $types .= 'i';

        $sets[] = 'detail = ?';
        $vals[] = (string)($data['detail'] ?? '');
        $types .= 's';

        $sets[] = 'price = ?';
        $vals[] = (float)($data['price'] ?? 0);
        $types .= 'd';

        if ($this->hasColumn('sale_price')) {
            $sets[] = 'sale_price = ?';
            $sale = (isset($data['sale_price']) && $data['sale_price'] !== '') ? (float)$data['sale_price'] : null;
            $vals[] = $sale;
            $types .= 'd';
        }

        if ($this->hasColumn('launch_date') && array_key_exists('launch_date', $data)) {
            $sets[] = 'launch_date = ?';
            $vals[] = (string)($data['launch_date'] ?? '');
            $types .= 's';
        }

        if ($this->hasColumn('image') && array_key_exists('image', $data)) {
            $sets[] = 'image = ?';
            $vals[] = (string)($data['image'] ?? '');
            $types .= 's';
        }

        if ($this->hasColumn('tag')) {
            $sets[] = 'tag = ?';
            $vals[] = (string)($data['tag'] ?? '');
            $types .= 's';
        }

        $sets[] = 'status = ?';
        $vals[] = (int)($data['status'] ?? 1);
        $types .= 'i';

        // auto touch updated_at when editing
        if ($this->hasColumn('updated_at')) {
            $sets[] = 'updated_at = NOW()';
        }

        $sql = "UPDATE haithanh_products SET " . implode(', ', $sets) . " WHERE product_id = ?";
        $vals[] = $product_id;
        $types .= 'i';

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$vals);
        return (bool)$stmt->execute();
    }

    // Lấy danh sách các sản phẩm
    public function getAll($filters = [], $status = 1, $trash = 0, $limit = LIMIT, $offset = 0)
{
    $sql = "SELECT * FROM haithanh_products WHERE trash = ? ";
    $types = "i";
    $params = [$trash];

    // status
    if ($status != -1) {
        $sql .= "AND status = ? ";
        $types .= "i";
        $params[] = $status;
    }

    if (!empty($filters['cat_id'])) {
        $sql .= "AND cat_id = ? ";
        $types .= "i";
        $params[] = (int)$filters['cat_id'];
    }

    if (!empty($filters['search'])) {
        $sql .= "AND product_name LIKE ? ";
        $types .= "s";
        $params[] = '%' . $filters['search'] . '%';
    }

    if (isset($filters['min_price']) && $filters['min_price'] !== '') {
        $sql .= "AND price >= ? ";
        $types .= "d";
        $params[] = (float)$filters['min_price'];
    }

    if (isset($filters['max_price']) && $filters['max_price'] !== '') {
        $sql .= "AND price <= ? ";
        $types .= "d";
        $params[] = (float)$filters['max_price'];
    }

    // LIMIT
    if ($limit != -1) {
        $limit  = max(1, (int)$limit);
        $offset = max(0, (int)$offset);

        $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ? ";
        $types .= "ii";
        $params[] = $limit;
        $params[] = $offset;
    } else {
        $sql .= " ORDER BY created_at DESC ";
    }

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

    // Lay cac san pham top
    public function gettopviewprodcut($filters = [], $status = 1, $trash = 0, $limit = LIMIT) 
    {
        $sql = "SELECT * FROM haithanh_products WHERE trash = ? AND status = ? "; 
        
        $stypes = "ii";
        $params = [$trash, $status];
        if (isset($filters['cat_id'])) {
            $sql .= "AND cat_id = ? ";
            $stypes .= "i";
            $params [] = $filters['cat_id'];
        }

        if (isset($filters['search'])) {
            $sql .= "AND product_name like ? ";
            $stypes .= "s";
            $params [] ='%'. $filters['search'] . '%';
        }
        $sql .= " ORDER BY view DESC LIMIT ? ";
        $stypes .= "i";
        $params[] = $limit; 

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($stypes, ...$params);
        $stmt->execute();
        
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    // Lay cac san pham hot 
    public function gethotproduct($filters = [], $status = 1, $trash = 0, $limit = LIMIT) 
    {
        // Backward-compatible alias: now uses a computed Hot score (view + recently updated)
        return $this->getHotProducts($filters, $status, $trash, $limit);
    }
    // Lấy sản phẩm theo alias
    public function getByAlias($alias)
    {
    $sql = "SELECT * FROM haithanh_products WHERE alias = ? AND trash = 0 AND status = 1";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $alias);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
    }
    public function getCount($filters = [], $status = 1, $trash = 0)
    {
        // Count products with the same filter logic as getAll()
        $sql = "SELECT COUNT(*) FROM haithanh_products WHERE trash = ? ";
        $types = "i";
        $params = [$trash];

        // status
        if ($status != -1) {
            $sql .= "AND status = ? ";
            $types .= "i";
            $params[] = (int)$status;
        }

        if (!empty($filters['cat_id'])) {
            $sql .= "AND cat_id = ? ";
            $types .= "i";
            $params[] = (int)$filters['cat_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= "AND product_name LIKE ? ";
            $types .= "s";
            $params[] = '%' . $filters['search'] . '%';
        }

        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $sql .= "AND price >= ? ";
            $types .= "d";
            $params[] = (float)$filters['min_price'];
        }

        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $sql .= "AND price <= ? ";
            $types .= "d";
            $params[] = (float)$filters['max_price'];
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_row();
        return (int)$row[0];
    }
    public function moveToTrash(int $product_id): bool
    {
        $sql = "UPDATE haithanh_products SET trash = 1 WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        return (bool)$stmt->execute();
    }

    public function restoreFromTrash(int $product_id): bool
    {
        $sql = "UPDATE haithanh_products SET trash = 0 WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        return (bool)$stmt->execute();
    }

    public function deleteForever(int $product_id): bool
    {
        $sql = "DELETE FROM haithanh_products WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        return (bool)$stmt->execute();
    }
    public function remove(int $product_id): bool
    {
        $sql = "DELETE FROM haithanh_products WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        return (bool)$stmt->execute();
    }
    public function toggleStatus($id, $status)
    {
        if ($status == 1) $status = 0;
        else $status = 1;
        $sql = "UPDATE haithanh_products SET status = ?  WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $status, $id);
        return $stmt->execute();
    }
}

?>

