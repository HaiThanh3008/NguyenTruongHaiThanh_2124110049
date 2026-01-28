<?php
// File: lib/database/model-category.php
require_once LIB_DIR . '/database/db.php';

class CategoryModel
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function countAll(int $trash = 0): int
    {
        $sql = "SELECT COUNT(*) AS total FROM haithanh_categories WHERE trash = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $trash);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    /**
     * Get categories for admin list (trash = 0). Includes both visible & hidden.
     */
    public function getAllAdmin(int $limit, int $offset): array
    {
        $sql = "SELECT * FROM haithanh_categories
                WHERE trash = 0
                ORDER BY cat_id DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTrash(int $limit, int $offset): array
    {
        $sql = "SELECT * FROM haithanh_categories
                WHERE trash = 1
                ORDER BY cat_id DESC
                LIMIT ? OFFSET ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM haithanh_categories WHERE cat_id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $name = trim((string)($data['cat_name'] ?? ''));
        $alias = trim((string)($data['alias'] ?? ''));
        $parent = (int)($data['parent_id'] ?? 0);
        $status = isset($data['status']) ? (int)$data['status'] : 1;

        if ($name === '') {
            throw new Exception("Category name is required.");
        }
        if ($alias === '') {
            // Fallback: generate alias (simple)
            $alias = $this->slugify($name);
        }

        $sql = "INSERT INTO haithanh_categories (cat_name, alias, parent_id, status, trash)
                VALUES (?, ?, ?, ?, 0)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssii", $name, $alias, $parent, $status);
        $stmt->execute();
        return (int)$this->conn->insert_id;
    }

    public function update(int $id, array $data): bool
    {
        $name = trim((string)($data['cat_name'] ?? ''));
        $alias = trim((string)($data['alias'] ?? ''));
        $parent = (int)($data['parent_id'] ?? 0);
        $status = isset($data['status']) ? (int)$data['status'] : 1;

        if ($name === '') {
            throw new Exception("Category name is required.");
        }
        if ($alias === '') {
            $alias = $this->slugify($name);
        }

        $sql = "UPDATE haithanh_categories
                SET cat_name = ?, alias = ?, parent_id = ?, status = ?
                WHERE cat_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssiii", $name, $alias, $parent, $status, $id);
        return (bool)$stmt->execute();
    }
    public function getAll(bool $includeTrash = false): array
{
    $sql = "SELECT * FROM haithanh_categories";

    if (!$includeTrash) {
        $sql .= " WHERE trash = 0";
    }

    $sql .= " ORDER BY cat_id DESC";

    $result = $this->conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}
    public function softDelete(int $id): bool
    {
        $sql = "UPDATE haithanh_categories SET trash = 1 WHERE cat_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return (bool)$stmt->execute();
    }

    public function restore(int $id): bool
    {
        $sql = "UPDATE haithanh_categories SET trash = 0 WHERE cat_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return (bool)$stmt->execute();
    }

    public function remove(int $id): bool
    {
        $sql = "DELETE FROM haithanh_categories WHERE cat_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return (bool)$stmt->execute();
    }

    public function toggleStatus(int $id): bool
    {
        $sql = "UPDATE haithanh_categories
                SET status = CASE WHEN status = 1 THEN 0 ELSE 1 END
                WHERE cat_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return (bool)$stmt->execute();
    }

    private function slugify(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('~[\s]+~u', '-', $text);
        $text = preg_replace('~[^\pL\pN\-]+~u', '', $text);
        $text = trim($text, '-');
        return $text ?: 'category';
    }
}
