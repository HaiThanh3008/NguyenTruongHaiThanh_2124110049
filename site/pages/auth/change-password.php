<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_once LIB_DIR . '/database/model-user.php';

require_login();
$cu = current_user();

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $old = (string)($_POST['old_password'] ?? '');
        $new = (string)($_POST['new_password'] ?? '');
        $confirm = (string)($_POST['confirm_password'] ?? '');

        if ($new === '' || strlen($new) < 6) {
            throw new Exception('Mật khẩu mới phải từ 6 ký tự.');
        }
        if ($new !== $confirm) {
            throw new Exception('Xác nhận mật khẩu không khớp.');
        }

        $userModel = new UserModel();
        $userModel->changePassword((int)$cu['user_id'], $old, $new);

        $message = "<div class='alert success'>✅ Đổi mật khẩu thành công.</div>";
    } catch (Exception $e) {
        $message = "<div class='alert error'>" . nl2br(htmlspecialchars($e->getMessage())) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đổi mật khẩu</title>
  <style>
    :root{
      --bg:#f5f7fb;--card:#ffffff;--text:#101828;--muted:#667085;
      --border:#e4e7ec;--primary:#10b981;--primary2:#22c55e;
      --shadow:0 18px 50px rgba(16,24,40,.10);--r:16px;
    }
    *{box-sizing:border-box}
    body{
      margin:0;min-height:100vh;
      font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;
      color:var(--text);
      background:
        radial-gradient(900px 520px at 15% 10%, rgba(16,185,129,.18), transparent 55%),
        radial-gradient(900px 520px at 85% 10%, rgba(59,130,246,.12), transparent 55%),
        linear-gradient(180deg,#fff,var(--bg));
    }
    .wrap{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px 14px}
    .card{
      width:min(460px,100%);
      background:var(--card);
      border:1px solid var(--border);
      border-radius:var(--r);
      box-shadow:var(--shadow);
      padding:22px;
    }
    h2{margin:0 0 14px;font-size:22px;font-weight:900}
    .field{margin-bottom:12px}
    .input{
      width:100%;height:44px;
      border-radius:12px;border:1px solid var(--border);
      background:#fff;color:var(--text);
      padding:10px 12px;outline:none;
      transition: box-shadow .15s, border-color .15s;
      font-size:14px;
    }
    .input:focus{border-color: rgba(16,185,129,.55);box-shadow:0 0 0 4px rgba(16,185,129,.12)}
    .btn{
      width:100%;height:44px;border:0;border-radius:12px;cursor:pointer;
      font-weight:800;letter-spacing:.2px;color:#0b1220;
      background:linear-gradient(135deg,var(--primary),var(--primary2));
    }
    .meta{margin-top:12px;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap}
    a{color:var(--text);text-decoration:none;font-weight:800;font-size:13px}
    a:hover{text-decoration:underline}
    .alert{border-radius:12px;padding:10px 12px;margin:0 0 12px;font-size:14px;border:1px solid var(--border)}
    .alert.success{border:1px solid rgba(34,197,94,.35);background:rgba(34,197,94,.10);color:#14532d}
    .alert.error{border:1px solid rgba(239,68,68,.35);background:rgba(239,68,68,.10);color:#991b1b}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h2>Đổi mật khẩu</h2>

      <?php echo $message; ?>

      <form method="POST">
        <div class="field">
          <input class="input" type="password" name="old_password" placeholder="Mật khẩu cũ" required>
        </div>
        <div class="field">
          <input class="input" type="password" name="new_password" placeholder="Mật khẩu mới" required>
        </div>
        <div class="field">
          <input class="input" type="password" name="confirm_password" placeholder="Xác nhận mật khẩu mới" required>
        </div>
        <button class="btn" type="submit">Cập nhật</button>
      </form>

      <div class="meta">
        <a href="<?php echo BASE_URL; ?>">← Về trang chủ</a>
        <a href="<?php echo BASE_URL; ?>user/profile">Hồ sơ</a>
      </div>
    </div>
  </div>
</body>
</html>
