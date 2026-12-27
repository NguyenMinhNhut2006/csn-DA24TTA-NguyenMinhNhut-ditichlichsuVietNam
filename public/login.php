<?php
require_once __DIR__ . '/../src/bootstrap.php';

/** Chỉ cho phép chuyển hướng về đường dẫn nội bộ. */
function safe_next(?string $next): string
{
    $next = (string)$next;
    return ($next !== '' && $next[0] === '/' && !str_starts_with($next, '//')) ? $next : base_url('tai-khoan');
}

$next = safe_next($_GET['next'] ?? $_POST['next'] ?? '');
if (is_logged_in()) {
    redirect($next);
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $st = $pdo->prepare('SELECT * FROM users WHERE username = ? OR email = ?');
    $st->execute([$username, $username]);
    $user = $st->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        login_user($user);
        flash('success', 'Chào mừng ' . ($user['full_name'] ?: $user['username']) . ' quay trở lại!');
        redirect($next);
    }
    $error = 'Tên đăng nhập hoặc mật khẩu không đúng.';
}

$pageTitle = 'Đăng nhập';
require TEMPLATES . '/header.php';
?>
<section class="auth-wrap">
    <div class="auth-card">
        <div class="top">
            <img src="<?= base_url('assets/img/logo.svg') ?>" alt="">
            <h1>Đăng nhập</h1>
            <p>Tiếp tục hành trình khám phá di sản</p>
        </div>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="next" value="<?= e($next) ?>">
            <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
            <div class="mb-3">
                <label class="form-label">Tên đăng nhập hoặc email</label>
                <div class="input-icon"><i class="bi bi-person"></i>
                    <input type="text" name="username" class="form-control" value="<?= e($username) ?>" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Mật khẩu</label>
                <div class="input-icon"><i class="bi bi-lock"></i>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <button class="btn btn-bronze w-100 py-2">Đăng nhập</button>
            <p class="text-center mt-3 mb-0 small">Chưa có tài khoản? <a href="<?= base_url('dang-ky') ?>" class="fw-semibold">Đăng ký ngay</a></p>
        </form>
    </div>
</section>
<?php require TEMPLATES . '/footer.php'; ?>
