<?php
require_once dirname(__DIR__, 3) . '/config.php';
require_once LIB_DIR . '/auth.php';
require_once LIB_DIR . '/database/model-user.php';

require_login();
$cu = current_user();
$userModel = new UserModel();

// Reload fresh data from DB (if possible)
$userDb = $userModel->getById((int)$cu['user_id']);
if ($userDb) {
    // Keep session in sync (only safe fields)
    $_SESSION['user']['fullname'] = $userDb['fullname'] ?? ($_SESSION['user']['fullname'] ?? '');
    $_SESSION['user']['email'] = $userDb['email'] ?? ($_SESSION['user']['email'] ?? '');
    $_SESSION['user']['avatar'] = $userDb['avatar'] ?? ($_SESSION['user']['avatar'] ?? null);
    $_SESSION['user']['user_type'] = $userDb['user_type'] ?? ($_SESSION['user']['user_type'] ?? 'user');
    $_SESSION['user']['admin_level'] = $userDb['admin_level'] ?? ($_SESSION['user']['admin_level'] ?? null);
    $cu = current_user();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $fullname = trim((string)($_POST['fullname'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));

        if ($fullname === '') {
            throw new Exception('Họ và tên không được để trống.');
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Email không hợp lệ.');
        }

        
        // Handle avatar upload (optional)
        $avatarPath = $cu['avatar'] ?? null;
        if (!empty($_FILES['avatar']['name'] ?? '')) {
            if (($_FILES['avatar']['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
                throw new Exception('Upload ảnh thất bại. Vui lòng thử lại.');
            }
            $tmp = $_FILES['avatar']['tmp_name'] ?? '';
            $size = (int)($_FILES['avatar']['size'] ?? 0);
            if ($size <= 0 || $size > 3 * 1024 * 1024) {
                throw new Exception('Ảnh đại diện tối đa 3MB.');
            }
            $ext = strtolower(pathinfo((string)($_FILES['avatar']['name'] ?? ''), PATHINFO_EXTENSION));
            $allow = ['jpg','jpeg','png','webp'];
            if (!in_array($ext, $allow, true)) {
                throw new Exception('Chỉ hỗ trợ ảnh: jpg, jpeg, png, webp.');
            }
            $dirAbs = ROOT_DIR . 'uploads' . DIRECTORY_SEPARATOR . 'avatars' . DIRECTORY_SEPARATOR;
            if (!is_dir($dirAbs)) @mkdir($dirAbs, 0777, true);

            $safeName = 'u' . (int)$cu['user_id'] . '_' . time() . '.' . $ext;
            $destAbs = $dirAbs . $safeName;
            if (!move_uploaded_file($tmp, $destAbs)) {
                throw new Exception('Không thể lưu ảnh. Kiểm tra quyền thư mục uploads/avatars.');
            }
            $avatarPath = 'uploads/avatars/' . $safeName;
        }
$ok = $userModel->updateProfile((int)$cu['user_id'], [
            'fullname' => $fullname,
            'email' => $email,
            'avatar' => $avatarPath,
        ]);

        if (!$ok) {
            throw new Exception('Cập nhật thất bại.');
        }

        // Update session
        $_SESSION['user']['fullname'] = $fullname;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['avatar'] = $avatarPath;
        $cu = current_user();

        $message = "<div class='alert success'>✅ Cập nhật thông tin thành công</div>";
    } catch (Exception $e) {
        $message = "<div class='alert error'>" . nl2br(htmlspecialchars($e->getMessage())) . "</div>";
    }
}

$displayName = trim((string)($cu['fullname'] ?? ''));
if ($displayName === '') $displayName = (string)($cu['username'] ?? 'User');

$roleLabel = is_admin($cu) ? 'Admin' : 'User';
$avatarUrl = trim((string)($cu['avatar'] ?? ''));
if ($avatarUrl === '') {
    // No random avatar: use a simple inline SVG placeholder
    $avatarSvg = "<svg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160'>" .
                "<defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'>" .
                "<stop offset='0' stop-color='#10b981'/><stop offset='1' stop-color='#22c55e'/>" .
                "</linearGradient></defs>" .
                "<rect width='160' height='160' rx='80' fill='url(#g)'/>" .
                "<circle cx='80' cy='62' r='26' fill='rgba(255,255,255,.85)'/>" .
                "<path d='M30 140c10-26 34-42 50-42s40 16 50 42' fill='rgba(255,255,255,.85)'/>" .
                "</svg>";
    $avatarUrl = 'data:image/svg+xml;charset=UTF-8,' . rawurlencode($avatarSvg);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Hồ sơ</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;font-family:'Poppins',sans-serif}
:root{
  --bg:#f6f8fc;
  --card:#ffffff;
  --text:#0f172a;
  --muted:#64748b;
  --border:rgba(15,23,42,.10);
  --primary:#10b981;
  --primary2:#22c55e;
  --shadow:0 18px 45px rgba(15,23,42,.10);
  --r:18px;
}
body{margin:0;min-height:100vh;background:linear-gradient(180deg,#ffffff,var(--bg));color:var(--text);padding:28px 16px}
.container{max-width:980px;margin:0 auto}
.card{background:var(--card);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow);padding:22px;margin-bottom:16px}
.header{display:flex;align-items:center;gap:16px;flex-wrap:wrap}
.avatar{width:84px;height:84px;border-radius:50%;overflow:hidden;border:3px solid rgba(16,185,129,.18);background:#eef2f7;flex-shrink:0}
.avatar img{width:100%;height:100%;object-fit:cover;display:block}
.info{flex:1;min-width:240px}
.info h2{margin:0 0 6px;font-size:22px;font-weight:700}
.info p{margin:6px 0;font-size:14px;color:var(--muted)}
.info b{color:var(--text);font-weight:600}
.actions{display:flex;gap:10px;flex-wrap:wrap}
.btn{display:inline-flex;align-items:center;justify-content:center;height:42px;padding:0 16px;border-radius:12px;border:0;cursor:pointer;font-size:14px;font-weight:700;text-decoration:none;transition:transform .06s,filter .15s,box-shadow .15s}
.btn-primary{background:linear-gradient(135deg,var(--primary),var(--primary2));color:#0b1220;box-shadow:0 10px 22px rgba(16,185,129,.18)}
.btn-ghost{background:#fff;border:1px solid rgba(15,23,42,.12);color:var(--text)}
.btn:hover{filter:brightness(1.02)}
.btn:active{transform:translateY(1px)}

h3{margin:0 0 12px;font-size:18px;font-weight:700}
.form-group{margin-bottom:12px}
label{display:block;margin-bottom:6px;font-size:13px;color:var(--muted);font-weight:500}
input{width:100%;height:44px;padding:10px 12px;border-radius:12px;border:1px solid rgba(15,23,42,.12);outline:none;font-size:14px;background:#fff;transition:border-color .15s,box-shadow .15s}
input:focus{border-color:rgba(16,185,129,.55);box-shadow:0 0 0 4px rgba(16,185,129,.12)}

.alert{border-radius:12px;padding:10px 12px;margin:0 0 12px;font-size:14px;border:1px solid rgba(15,23,42,.10);background:#f8fafc}
.alert.success{border:1px solid rgba(34,197,94,.35);background:rgba(34,197,94,.10);color:#14532d}
.alert.error{border:1px solid rgba(239,68,68,.35);background:rgba(239,68,68,.10);color:#991b1b}

@media (max-width:560px){
  .actions{width:100%}
  .btn{width:100%}
}
</style>
</head>
<body>
  <div class="container">
    <div class="card">
      <div class="header">
        <div class="avatar"><img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar"></div>
        <div class="info">
          <h2><?php echo htmlspecialchars($displayName); ?></h2>
          <p><b>Username:</b> <?php echo htmlspecialchars((string)($cu['username'] ?? '')); ?></p>
          <p><b>Email:</b> <?php echo htmlspecialchars((string)($cu['email'] ?? '')); ?></p>
          <p><b>Loại người dùng:</b> <?php echo htmlspecialchars($roleLabel); ?></p>
        </div>
        <div class="actions">
          <a class="btn btn-ghost" href="<?php echo BASE_URL; ?>">Trang chủ</a>
          <a class="btn btn-primary" href="<?php echo BASE_URL; ?>user/change-password">Đổi mật khẩu</a>
        </div>
      </div>
    </div>

    <div class="card">
      <h3>✏️ Cập nhật thông tin cá nhân</h3>
      <?php echo $message; ?>

      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Họ và tên</label>
          <input type="text" name="fullname" value="<?php echo htmlspecialchars((string)($cu['fullname'] ?? '')); ?>" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="<?php echo htmlspecialchars((string)($cu['email'] ?? '')); ?>" required>
        </div>
        <div class="form-group">
          <label>Ảnh đại diện</label>
          <input type="file" name="avatar" accept="image/*">
          <small style="color:#64748b">Hỗ trợ jpg/png/webp, tối đa 3MB.</small>
        </div>
        <button class="btn btn-primary" type="submit">Cập nhật thông tin</button>
      </form>
    </div>
  </div>
</body>
</html>
