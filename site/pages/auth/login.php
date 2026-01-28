<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/database/model-user.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $userModel = new UserModel();
        $user = $userModel->loginUser($_POST);

        $_SESSION['user'] = $user;

        // Nếu có yêu cầu quay lại trang trước khi đăng nhập (ví dụ: giỏ hàng)
        if (!empty($_SESSION['redirect_after_login'])) {
            $redirect = (string)$_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header('Location: ' . $redirect);
            exit;
        }

        if (($user['user_type'] ?? '') === 'admin') {
            header("Location: " . BASE_URL . "admin/product");
        } else {
            header("Location: " . BASE_URL);
        }
        exit;

    } catch (Exception $e) {
        $message = "<div class='alert'>"
                 . nl2br(htmlspecialchars($e->getMessage()))
                 . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng nhập</title>
  <style>
  :root{
    --bg:#0b1220;--card:#0f172a;--text:#e5e7eb;--muted:#9ca3af;
    --border:rgba(255,255,255,.08);--primary:#f59e0b;--primary2:#fb923c;
    --shadow:0 18px 60px rgba(0,0,0,.35);--r:16px;
  }
  *{box-sizing:border-box}
  body{
    margin:0;min-height:100vh;
    font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;
    color:var(--text);
    background:
      radial-gradient(900px 520px at 15% 10%, rgba(245,158,11,.22), transparent 55%),
      radial-gradient(900px 520px at 85% 12%, rgba(251,146,60,.18), transparent 55%),
      linear-gradient(180deg,#0b1220,#060a14);
  }
  .auth{
    min-height:100vh;display:flex;align-items:center;justify-content:center;
    padding:24px 14px;
  }
  .card{
    width:min(420px,100%);
    background:linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.03));
    border:1px solid var(--border);
    border-radius:var(--r);
    box-shadow:var(--shadow);
    backdrop-filter: blur(10px);
    overflow:hidden;
    padding:22px;
  }
  h2{margin:0 0 14px;font-size:22px;font-weight:900;letter-spacing:.2px}
  .field{margin-bottom:12px}
  .input{
    width:100%;height:44px;
    border-radius:12px;border:1px solid var(--border);
    background:rgba(15,23,42,.55);
    color:var(--text);
    padding:10px 12px;
    outline:none;
    transition: box-shadow .15s, border-color .15s;
    font-size:14px;
  }
  .input::placeholder{color:rgba(229,231,235,.45)}
  .input:focus{
    border-color: rgba(245,158,11,.55);
    box-shadow:0 0 0 4px rgba(245,158,11,.18);
  }
  .btn{
    width:100%;height:44px;border:0;border-radius:12px;cursor:pointer;
    font-weight:800;letter-spacing:.2px;color:#111827;
    background:linear-gradient(135deg,var(--primary),var(--primary2));
    transition: filter .15s, transform .06s;
  }
  .btn:hover{filter:brightness(1.05)}
  .btn:active{transform:translateY(1px)}
  .extra{
    margin-top:12px;
    color:var(--muted);
    font-size:13px;
  }
  a{color:var(--text);text-decoration:none;font-weight:800}
  a:hover{text-decoration:underline}
  .alert{
    border-radius:12px;padding:10px 12px;margin-bottom:12px;font-size:14px;
    border:1px solid rgba(239,68,68,.35);
    background:rgba(239,68,68,.10);color:#fecaca;
  }
  </style>
</head>

<body>
  <div class="auth">
    <div class="card">
      <h2>Đăng nhập</h2>

      <?php echo $message; ?>

      <form method="POST">
        <div class="field">
          <input class="input" type="text" name="username" placeholder="👤 Username" required>
        </div>
        <div class="field">
          <input class="input" type="password" name="password" placeholder="Mật khẩu" required>
        </div>
        <button class="btn" type="submit">Đăng nhập</button>
      </form>

      <div class="extra">
        Chưa có tài khoản? <a href="<?= BASE_URL ?>user/register">Đăng ký</a>
      </div>
    </div>
  </div>
</body>
</html>
