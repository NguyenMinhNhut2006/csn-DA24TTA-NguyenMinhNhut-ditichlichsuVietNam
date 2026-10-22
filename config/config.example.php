<?php
// Sao chép file này thành config.php rồi sửa thông tin cho phù hợp máy của bạn.
// config.php chứa mật khẩu nên KHÔNG đưa lên git / không nộp kèm mã nguồn công khai.
return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'heritage_db',
        'user' => 'root',
        'pass' => '',
    ],
    // Đường dẫn URL tới thư mục public. Ví dụ đặt project ở C:\xampp\htdocs\di-tich
    // thì base_url là '/di-tich/public'. Nếu DocumentRoot trỏ thẳng vào public thì để ''.
    'base_url' => '/di-tich/public',
    // true: hiện chi tiết lỗi (chỉ dùng khi phát triển). false: ẩn lỗi với người dùng.
    'debug' => false,
    'upload_max_bytes' => 2 * 1024 * 1024,
];
