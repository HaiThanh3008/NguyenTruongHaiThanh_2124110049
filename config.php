<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Absolute root path of project
define('ROOT_PATH', __DIR__);
// Cấu hình cơ sở dữ liệu
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'haithanh_2124110049');

// Cấu hình website
define('BASE_URL', 'http://HaiThanh_Web.test/');
define('ADMIN_EMAIL', 'admin@example.com');
define('SITE_NAME', 'AutoMart');
define('PATH_TO_IMAGES', BASE_URL.'uploads/images/');
define('PATH_TO_ASSETS', BASE_URL.'site/assets/');

// Cấu hình thư mục (dùng đường dẫn tuyệt đối để không lỗi require/include)
define('INCLUDES_DIR', ROOT_PATH . '/site/includes/');
define('LIB_DIR', ROOT_PATH . '/lib');
define('LAYOUTS_DIR', ROOT_PATH . '/site/layouts');
define('UPLOAD_DIR', ROOT_PATH . '/uploads/'); 
define('PATH_TO_ADMIN_ASSETS', BASE_URL.'admin/assets/');
define('ADMIN_INCLUDES_DIR', ROOT_PATH . '/admin/includes/');
define('ADMIN_LAYOUTS_DIR', ROOT_PATH . '/admin/layouts/');

// Các cài đặt khác
define('LIMIT', 12);
?>
<?php
if (!defined('ROOT_DIR')) define('ROOT_DIR', dirname(__FILE__) . DIRECTORY_SEPARATOR);
if (!defined('SITE_DIR')) define('SITE_DIR', ROOT_DIR . 'site' . DIRECTORY_SEPARATOR);
if (!defined('ADMIN_DIR')) define('ADMIN_DIR', ROOT_DIR . 'admin' . DIRECTORY_SEPARATOR);

// ==== INVOICE / QR / MAIL CONFIG ====
if (!defined('SITE_NAME')) define('SITE_NAME', 'MyShop');

// VietQR (optional): https://img.vietqr.io
// Example: BANK_CODE = 'VCB' (Vietcombank), BANK_ACCOUNT = '0123456789'
if (!defined('BANK_CODE')) define('BANK_CODE', ''); 
if (!defined('BANK_ACCOUNT')) define('BANK_ACCOUNT', '');
if (!defined('BANK_NAME')) define('BANK_NAME', '');

// Protect invoice links
if (!defined('INVOICE_SECRET')) define('INVOICE_SECRET', 'haithanh-secret-change-this');

// PDF export via headless Chromium (optional). On Windows: set full path to chrome/chromium exe.
if (!defined('CHROMIUM_PATH')) define('CHROMIUM_PATH', 'chromium');

// Email sender (uses PHP mail())
if (!defined('MAIL_FROM')) define('MAIL_FROM', 'no-reply@myshop.local');
if (!defined('MAIL_FROM_NAME')) define('MAIL_FROM_NAME', SITE_NAME);
?>