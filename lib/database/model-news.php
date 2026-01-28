<?php
require_once __DIR__ . '/db.php';

class NewsModel
{
    private mysqli $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /**
     * Public list (status=1). Optionally filter by type_id.
     */
    public function getAll(int $limit, int $offset, ?int $typeId = null)
    {
        $sql = "SELECT n.*, t.name AS type_name, t.slug AS type_slug
                FROM news n
                LEFT JOIN news_types t ON t.id = n.type_id
                WHERE n.status = 1";
        $params = [];
        $types  = '';

        if ($typeId !== null && $typeId > 0) {
            $sql .= " AND n.type_id = ?";
            $params[] = $typeId;
            $types .= 'i';
        }

        $sql .= " ORDER BY n.id DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function countAll(?int $typeId = null): int
    {
        $sql = "SELECT COUNT(*) AS total FROM news WHERE status = 1";
        $params = [];
        $types  = '';
        if ($typeId !== null && $typeId > 0) {
            $sql .= " AND type_id = ?";
            $params[] = $typeId;
            $types .= 'i';
        }

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return 0;
        if (!empty($params)) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rs = $stmt->get_result();
        $row = $rs ? $rs->fetch_assoc() : null;
        return (int)($row['total'] ?? 0);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT n.*, t.name AS type_name, t.slug AS type_slug
             FROM news n
             LEFT JOIN news_types t ON t.id = n.type_id
             WHERE n.id = ?"
        );
        if (!$stmt) return null;
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $rs = $stmt->get_result();
        return $rs ? ($rs->fetch_assoc() ?: null) : null;
    }

    /** ADMIN **/
    public function adminGetAll(int $limit, int $offset, ?int $typeId = null)
    {
        $sql = "SELECT n.*, t.name AS type_name
                FROM news n
                LEFT JOIN news_types t ON t.id = n.type_id
                WHERE 1=1";
        $params = [];
        $types  = '';
        if ($typeId !== null && $typeId > 0) {
            $sql .= " AND n.type_id = ?";
            $params[] = $typeId;
            $types .= 'i';
        }
        $sql .= " ORDER BY n.id DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        $types .= 'ii';

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function adminCountAll(?int $typeId = null): int
    {
        $sql = "SELECT COUNT(*) AS total FROM news WHERE 1=1";
        $params = [];
        $types  = '';
        if ($typeId !== null && $typeId > 0) {
            $sql .= " AND type_id = ?";
            $params[] = $typeId;
            $types .= 'i';
        }

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return 0;
        if (!empty($params)) $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $rs = $stmt->get_result();
        $row = $rs ? $rs->fetch_assoc() : null;
        return (int)($row['total'] ?? 0);
    }

    public function create(array $data): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO news(title, slug, type_id, summary, content, image, status)
             VALUES(?,?,?,?,?,?,?)"
        );
        if (!$stmt) return false;

        $title   = (string)($data['title'] ?? '');
        $slug    = (string)($data['slug'] ?? '');
        $typeId  = (int)($data['type_id'] ?? 0);
        $summary = (string)($data['summary'] ?? '');
        $content = (string)($data['content'] ?? '');
        $image   = (string)($data['image'] ?? '');
        $status  = (int)($data['status'] ?? 1);

        $stmt->bind_param('ssisssi', $title, $slug, $typeId, $summary, $content, $image, $status);
        return $stmt->execute();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE news SET title=?, slug=?, type_id=?, summary=?, content=?, image=?, status=? WHERE id=?"
        );
        if (!$stmt) return false;

        $title   = (string)($data['title'] ?? '');
        $slug    = (string)($data['slug'] ?? '');
        $typeId  = (int)($data['type_id'] ?? 0);
        $summary = (string)($data['summary'] ?? '');
        $content = (string)($data['content'] ?? '');
        $image   = (string)($data['image'] ?? '');
        $status  = (int)($data['status'] ?? 1);

        $stmt->bind_param('ssisssii', $title, $slug, $typeId, $summary, $content, $image, $status, $id);
        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM news WHERE id=?");
        if (!$stmt) return false;
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function toggleStatus(int $id): bool
    {
        $stmt = $this->conn->prepare("UPDATE news SET status = IF(status=1,0,1) WHERE id=?");
        if (!$stmt) return false;
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
