<?php
require_once __DIR__ . "/config.php";
require_once __DIR__ . "/route.php";

// Lấy URL hiện tại (không tính query string)
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

// Bỏ phần thư mục chứa index.php (vd: /HaiThanh_Web) để khớp key trong route.php
$base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
$base = rtrim($base, '/');

if ($base !== '' && $base !== '/' && strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base));
}

$route = trim($uri, '/'); // "/" => ""

// Check route tồn tại
if (!array_key_exists($route, $routes)) {
    http_response_code(404);
    echo "404 - Route not found";
    exit;
}

// Include bằng đường dẫn tuyệt đối
$relative = $routes[$route];
$file = __DIR__ . '/' . ltrim($relative, '/');

if (!file_exists($file)) {
    http_response_code(500);
    echo "500 - Route file missing: " . htmlspecialchars($relative);
    exit;
}

require_once $file;
