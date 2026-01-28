<?php
require_once __DIR__ . '/db.php';

class NewsTypeModel
{
    private mysqli $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAllActive(): array
    {
        $rs = $this->conn->query("SELECT * FROM news_types WHERE status=1 ORDER BY id ASC");
        return $rs ? ($rs->fetch_all(MYSQLI_ASSOC) ?: []) : [];
    }

    public function getAll(): array
    {
        $rs = $this->conn->query("SELECT * FROM news_types ORDER BY id ASC");
        return $rs ? ($rs->fetch_all(MYSQLI_ASSOC) ?: []) : [];
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM news_types WHERE id=?");
        if (!$stmt) return null;
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $rs = $stmt->get_result();
        return $rs ? ($rs->fetch_assoc() ?: null) : null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->conn->prepare("INSERT INTO news_types(name, slug, status) VALUES(?,?,?)");
        if (!$stmt) return false;
        $name = (string)($data['name'] ?? '');
        $slug = (string)($data['slug'] ?? '');
        $status = (int)($data['status'] ?? 1);
        $stmt->bind_param('ssi', $name, $slug, $status);
        return $stmt->execute();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare("UPDATE news_types SET name=?, slug=?, status=? WHERE id=?");
        if (!$stmt) return false;
        $name = (string)($data['name'] ?? '');
        $slug = (string)($data['slug'] ?? '');
        $status = (int)($data['status'] ?? 1);
        $stmt->bind_param('ssii', $name, $slug, $status, $id);
        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM news_types WHERE id=?");
        if (!$stmt) return false;
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function toggleStatus(int $id): bool
    {
        $stmt = $this->conn->prepare("UPDATE news_types SET status = IF(status=1,0,1) WHERE id=?");
        if (!$stmt) return false;
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
