<?php
// Tạo tài khoản quản trị từ dòng lệnh (không lưu mật khẩu trong file SQL hay mã nguồn).
// Cách dùng:  C:\xampp\php\php.exe database\create_admin.php
require __DIR__ . '/../src/bootstrap.php';

if (PHP_SAPI !== 'cli') {
    exit('Chỉ chạy được từ dòng lệnh.');
}

function ask(string $label): string
{
    echo $label;
    // Bỏ cả ký tự BOM mà PowerShell có thể chèn vào đầu dữ liệu nhập.
    return trim((string) fgets(STDIN), " \t\n\r\0\x0B\xEF\xBB\xBF");
}

$username = ask('Tên đăng nhập: ');
$password = ask('Mật khẩu (tối thiểu 8 ký tự): ');

if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $username)) {
    exit("Tên đăng nhập chỉ gồm chữ không dấu, số, dấu _ hoặc . (3-50 ký tự).\n");
}
if (strlen($password) < 8) {
    exit("Mật khẩu phải có ít nhất 8 ký tự.\n");
}
if (user_find_by_username($username)) {
    exit("Tên đăng nhập đã tồn tại.\n");
}

user_create($username, $password);
echo "Đã tạo tài khoản quản trị: {$username}\n";
