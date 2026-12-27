<?php
require_once __DIR__ . '/../../src/bootstrap.php';

if (is_admin()) {
    redirect(base_url('quan-tri'));
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $st = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $st->execute([$username]);
    $user = $st->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        $error = 'Sai tên đăng nhập hoặc mật khẩu!';
    } elseif ($user['role'] !== 'admin') {
        $error = 'Tài khoản này không có quyền quản trị.';
    } else {
        login_user($user);
        flash('success', 'Đăng nhập thành công. Chúc bạn một ngày làm việc hiệu quả!');
        redirect(base_url('quan-tri'));
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập quản trị · Di Sản Việt</title>
    <link rel="icon" href="<?= base_url('assets/img/logo.svg') ?>" type="image/svg+xml">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap&subset=vietnamese" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/admin.css') ?>" rel="stylesheet">
</head>
<body>
<div class="admin-login">
    <div class="login-skyline"></div>
    <div class="auth-card">
        <div class="top">
            <img src="<?= base_url('assets/img/logo.svg') ?>" alt="">
            <h1>Khu quản trị</h1>
            <p>Di Sản Việt · Hồn thiêng sông núi</p>
        </div>
        <form method="post">
            <?= csrf_field() ?>
            <?php if ($error): ?><div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle me-1"></i><?= e($error) ?></div><?php endif; ?>
            <div class="mb-3">
                <label class="form-label">Tên đăng nhập</label>
                <div class="input-icon"><i class="bi bi-person-badge"></i>
                    <input type="text" name="username" class="form-control" value="<?= e($username) ?>" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Mật khẩu</label>
                <div class="input-icon"><i class="bi bi-key"></i>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <button class="btn btn-bronze w-100 py-2"><i class="bi bi-box-arrow-in-right me-1"></i>Đăng nhập</button>
            <p class="text-center mt-3 mb-0 small"><a href="<?= base_url() ?>"><i class="bi bi-arrow-left"></i> Về trang chủ</a></p>
        </form>
    </div>
</div>
<script src="<?= base_url('assets/js/kiem-tra-form.js') ?>"></script>
</body>
</html>
