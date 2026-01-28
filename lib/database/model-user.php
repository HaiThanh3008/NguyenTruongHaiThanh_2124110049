<?php
// lib/database/model-user.php
// UserModel sử dụng mysqli (Database class) và bảng `users`.

require_once __DIR__ . '/db.php';

class UserModel
{
    private $conn;
    private $table = 'haithanh_users';

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    /**
     * Đăng ký user
     * Expected fields: username, fullname, email, password, confirm_password
     */
    public function addUser(array $data)
    {
        $errors = [];

        $username = trim($data['username'] ?? '');
        $fullname = trim($data['fullname'] ?? '');
        $email    = trim($data['email'] ?? '');
        $password = (string)($data['password'] ?? '');
        $confirm  = (string)($data['confirm_password'] ?? '');

        if ($username === '' || strlen($username) < 3) $errors[] = 'Tên đăng nhập phải từ 3 ký tự.';
        if ($fullname === '') $errors[] = 'Họ tên không được để trống.';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
        if ($password === '' || strlen($password) < 6) $errors[] = 'Mật khẩu phải từ 6 ký tự.';
        if ($password !== $confirm) $errors[] = 'Mật khẩu xác nhận không khớp.';

        if (!empty($errors)) {
            throw new Exception(implode("\n", $errors));
        }

        // Check username
        $sql = "SELECT user_id FROM {$this->table} WHERE username = ? AND trash = 0 LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) throw new Exception('SQL error: ' . $this->conn->error);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            throw new Exception('Tên đăng nhập đã tồn tại.');
        }
        $stmt->close();

        // Check email
        $sql = "SELECT user_id FROM {$this->table} WHERE email = ? AND trash = 0 LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) throw new Exception('SQL error: ' . $this->conn->error);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            throw new Exception('Email đã được sử dụng.');
        }
        $stmt->close();

        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $status = 1;
        $trash = 0;
        $user_type = 'user';
        $admin_level = null;
        $avatar = $data['avatar'] ?? null;

        $sql = "INSERT INTO {$this->table}
                (username, fullname, pass, status, trash, email, user_type, admin_level, created_at, updated_at, avatar)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW(), ?)";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) throw new Exception('SQL error: ' . $this->conn->error);

        $stmt->bind_param(
            'sssiissss',
            $username,
            $fullname,
            $hashed,
            $status,
            $trash,
            $email,
            $user_type,
            $admin_level,
            $avatar
        );

        if (!$stmt->execute()) {
            $err = $stmt->error;
            $stmt->close();
            throw new Exception('Đăng ký thất bại: ' . $err);
        }

        $newId = $stmt->insert_id;
        $stmt->close();
        return $newId;
    }

    /**
     * Đăng nhập
     * Expected fields: username, password
     */
    public function loginUser(array $data)
    {
        $username = trim($data['username'] ?? '');
        $password = (string)($data['password'] ?? '');

        if ($username === '' || $password === '') {
            throw new Exception('Vui lòng nhập username và mật khẩu.');
        }

        $sql = "SELECT user_id, username, fullname, pass, status, trash, email, user_type, admin_level, avatar
                FROM {$this->table}
                WHERE username = ? AND trash = 0
                LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) throw new Exception('SQL error: ' . $this->conn->error);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $stmt->close();
            throw new Exception('Sai username hoặc mật khẩu.');
        }

        $user = $result->fetch_assoc();
        $stmt->close();

        if ((int)$user['status'] !== 1) {
            throw new Exception('Tài khoản đang bị khóa.');
        }

        if (!password_verify($password, $user['pass'])) {
            throw new Exception('Sai username hoặc mật khẩu.');
        }

        return [
            'user_id'      => $user['user_id'],
            'username'     => $user['username'],
            'fullname'     => $user['fullname'],
            'email'        => $user['email'],
            'user_type'    => $user['user_type'],
            'admin_level'  => $user['admin_level'],
            'avatar'       => $user['avatar'],
        ];
    }

    public function getById(int $id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ? AND trash = 0 LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) throw new Exception('SQL error: ' . $this->conn->error);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }

    public function updateProfile(int $user_id, array $data)
    {
        $fullname = trim($data['fullname'] ?? '');
        $email    = trim($data['email'] ?? '');
        $avatar   = $data['avatar'] ?? null;

        $sql = "UPDATE {$this->table}
                SET fullname = ?, email = ?, avatar = ?, updated_at = NOW()
                WHERE user_id = ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) throw new Exception('SQL error: ' . $this->conn->error);
        $stmt->bind_param('sssi', $fullname, $email, $avatar, $user_id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function changePassword(int $user_id, string $old, string $new)
    {
        $sql = "SELECT pass FROM {$this->table} WHERE user_id = ? AND trash = 0 LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) throw new Exception('SQL error: ' . $this->conn->error);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();
        $stmt->close();

        if (!$row) throw new Exception('Không tìm thấy người dùng.');
        if (!password_verify($old, $row['pass'])) throw new Exception('Mật khẩu cũ không đúng.');

        $hash = password_hash($new, PASSWORD_DEFAULT);
        $sql = "UPDATE {$this->table} SET pass = ?, updated_at = NOW() WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) throw new Exception('SQL error: ' . $this->conn->error);
        $stmt->bind_param('si', $hash, $user_id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
