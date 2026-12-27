<?php
$host = 'localhost';
$dbname = 'heritage_db';
$username = 'root';
$password = ''; // Mặc định của XAMPP là rỗng

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Tạo thêm biến $conn phòng trường hợp file cũ gọi $conn
    $conn = $pdo;
} catch (PDOException $e) {
    http_response_code(500);
    die('<meta charset="UTF-8"><div style="font-family:sans-serif;max-width:560px;margin:80px auto;padding:24px;border:1px solid #d9b77a;border-radius:12px;background:#fffaf0">'
        . '<h2 style="color:#8e1f1a;margin-top:0">Không kết nối được cơ sở dữ liệu</h2>'
        . '<p>Hãy kiểm tra MySQL trong XAMPP đã được bật, và cơ sở dữ liệu <b>heritage_db</b> đã được tạo bằng file <code>database/full_setup.sql</code>.</p>'
        . '<p style="color:#777;font-size:13px">Chi tiết kỹ thuật: ' . htmlspecialchars($e->getMessage()) . '</p></div>');
}

// Tạo thêm hàm db() phòng trường hợp các file mẫu cũ trong dự án gọi db()
if (!function_exists('db')) {
    function db() {
        global $pdo;
        return $pdo;
    }
}