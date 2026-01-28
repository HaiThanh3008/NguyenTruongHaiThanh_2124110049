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
        $userId = $userModel->addUser($_POST);

        if ($userId === false) {
            throw new Exception("Đăng ký thất bại, vui lòng thử lại.");
        }

        $message = "<div class='alert alert-success'>✅ Đăng ký thành công! "
                 . "<a href='" . BASE_URL . "user/login'>Đăng nhập ngay</a></div>";
    } catch (Exception $e) {
        $message = "<div class='alert alert-danger'>"
                 . nl2br(htmlspecialchars($e->getMessage()))
                 . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Đăng ký</title>
  <style>
  :root{
    --bg:#f5f7fb;--card:#ffffff;--text:#101828;--muted:#667085;
    --border:#e4e7ec;--primary:#f59e0b;--primary2:#fb923c;
    --shadow:0 18px 50px rgba(16,24,40,.10);--r:16px;
  }
  *{box-sizing:border-box}
  body{
    margin:0;min-height:100vh;
    font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;
    color:var(--text);
    background:
      radial-gradient(900px 520px at 15% 10%, rgba(245,158,11,.18), transparent 55%),
      radial-gradient(900px 520px at 85% 10%, rgba(251,146,60,.14), transparent 55%),
      linear-gradient(180deg,#fff,var(--bg));
  }
  .auth{
    min-height:100vh;display:flex;align-items:center;justify-content:center;
    padding:24px 14px;
  }
  .card{
    width:min(520px,100%);
    background:var(--card);
    border:1px solid var(--border);
    border-radius:var(--r);
    box-shadow:var(--shadow);
    overflow:hidden;
    padding:22px;
  }
  .title{
    margin:0 0 6px;
    font-size:22px;font-weight:900;letter-spacing:.2px
  }
  .sub{
    margin:0 0 14px;
    color:var(--muted);font-size:14px
  }
  .field{margin-bottom:12px}
  .input{
    width:100%;height:44px;
    border-radius:12px;border:1px solid var(--border);
    background:#fff;color:var(--text);
    padding:10px 12px;outline:none;
    transition: box-shadow .15s, border-color .15s;
    font-size:14px;
  }
  .input:focus{
    border-color: rgba(245,158,11,.60);
    box-shadow:0 0 0 4px rgba(245,158,11,.16);
  }
  .btn{
    width:100%;height:44px;border:0;border-radius:12px;cursor:pointer;
    font-weight:800;letter-spacing:.2px;color:#111827;
    background:linear-gradient(135deg,var(--primary),var(--primary2));
    transition: filter .15s, transform .06s;
  }
  .btn:hover{filter:brightness(1.03)}
  .btn:active{transform:translateY(1px)}
  a{color:var(--text);text-decoration:none;font-weight:800;font-size:13px}
  a:hover{text-decoration:underline}
  .alert{
    border-radius:12px;padding:10px 12px;margin: 0 0 12px;
    font-size:14px;border:1px solid var(--border);
    background:#f8fafc;
  }
  .alert-success{
    border:1px solid rgba(34,197,94,.35);
    background:rgba(34,197,94,.10);color:#14532d;
  }
  .alert-danger{
    border:1px solid rgba(239,68,68,.35);
    background:rgba(239,68,68,.10);color:#991b1b;
  }
  </style>
</head>
<body>

  <div class="auth">
    <div class="card">
      <h2 class="title">Tạo tài khoản</h2>
      <p class="sub">Điền thông tin để đăng ký</p>

      <?php echo $message; ?>

      <form method="POST">
        <div class="field">
          <input class="input" type="text" name="username" placeholder="👤 Username" required>
        </div>
        <div class="field">
          <input class="input" type="text" name="fullname" placeholder="Họ và tên" required>
        </div>
        <div class="field">
          <input class="input" type="email" name="email" placeholder="Email" required>
        </div>
        <div class="field">
          <input class="input" type="password" name="password" placeholder="Mật khẩu" required>
        </div>
        <div class="field">
          <input class="input" type="password" name="confirm_password" placeholder="Xác nhận mật khẩu" required>
        </div>

        <button class="btn" type="submit">Đăng ký</button>
      </form>
    </div>
  </div>

</body>
</html>
