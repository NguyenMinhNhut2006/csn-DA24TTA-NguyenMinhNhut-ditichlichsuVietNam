<?php
// Đăng xuất bằng POST + CSRF để trang web khác không thể ép người dùng đăng xuất.
require __DIR__ . '/../../src/bootstrap.php';

if (is_post()) {
    csrf_verify();
    logout();
}
redirect('admin/login.php');
