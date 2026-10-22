<?php
require __DIR__ . '/../../src/bootstrap.php';

if (current_user()) {
    redirect('admin/index.php');
}

$error = null;
$username = '';
if (is_post()) {
    csrf_verify();
    $username = input_str($_POST, 'username');
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    if (attempt_login($username, $password)) {
        redirect('admin/index.php');
    }
    // Thông báo chung, không tiết lộ là sai tên đăng nhập hay sai mật khẩu.
    $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
}

render('admin/login', ['pageTitle' => 'Đăng nhập', 'error' => $error, 'username' => $username], 'admin');
