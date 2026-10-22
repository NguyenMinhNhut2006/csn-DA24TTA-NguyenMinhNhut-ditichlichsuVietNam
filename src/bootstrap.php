<?php
// File được nạp đầu tiên ở mọi trang: đọc cấu hình, xử lý lỗi, mở session, nạp các hàm.
declare(strict_types=1);

const ROOT_DIR = __DIR__ . '/..';
const TEMPLATE_DIR = ROOT_DIR . '/templates';
const UPLOAD_DIR = ROOT_DIR . '/public/uploads';

$configFile = ROOT_DIR . '/config/config.php';
if (!is_file($configFile)) {
    http_response_code(500);
    exit('Thiếu file config/config.php. Hãy sao chép config/config.example.php thành config/config.php.');
}
$GLOBALS['app_config'] = require $configFile;

function config(string $key): mixed
{
    return $GLOBALS['app_config'][$key] ?? null;
}

// Không bao giờ hiện lỗi PHP/SQL cho người dùng; ghi vào log của máy chủ.
error_reporting(E_ALL);
ini_set('display_errors', config('debug') ? '1' : '0');
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo config('debug')
        ? '<pre>' . htmlspecialchars((string) $e) . '</pre>'
        : 'Đã xảy ra lỗi hệ thống. Vui lòng thử lại sau.';
});

// Session an toàn: cookie không đọc được bằng JavaScript, không gửi kèm request từ site khác.
if (PHP_SAPI !== 'cli') {
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

require __DIR__ . '/db.php';
require __DIR__ . '/helpers.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/upload.php';
require __DIR__ . '/validation.php';
require __DIR__ . '/models/user_model.php';
require __DIR__ . '/models/province_model.php';
require __DIR__ . '/models/type_model.php';
require __DIR__ . '/models/site_model.php';
require __DIR__ . '/models/image_model.php';
