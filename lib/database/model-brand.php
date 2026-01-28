<?php
require_once LIB_DIR . '/database/db.php';

class BrandModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    
    }

    // Lấy tất cả thương hiệu (chỉ những cái đang hoạt động, chưa xóa)
    public function getAll($status = 1, $trash = 0)
    {
        $sql = "SELECT * 
                FROM haithanh_brands
                WHERE status = ? AND trash = ? 
                ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $status, $trash);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}




