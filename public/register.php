<?php
require_once __DIR__ . '/../src/bootstrap.php';

if (is_logged_in()) {
    redirect(base_url('tai-khoan'));
}

$errors = [];
$data = ['full_name' => '', 'username' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $data['full_name'] = trim($_POST['full_name'] ?? '');
    $data['username']  = trim($_POST['username'] ?? '');
    $data['email']     = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (mb_strlen($data['full_name']) < 2) {
        $errors[] = 'Vui lòng nhập họ tên.';
    }
    if (!preg_match('/^[a-zA-Z0-9_.]{4,30}$/', $data['username'])) {
        $errors[] = 'Tên đăng nhập 4–30 ký tự, chỉ gồm chữ không dấu, số, dấu chấm hoặc gạch dưới.';
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không hợp lệ.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Mật khẩu cần ít nhất 6 ký tự.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Mật khẩu nhập lại không khớp.';
    }
    if (!$errors) {
        $st = $pdo->prepare('SELECT username, email FROM users WHERE username = ? OR email = ?');
        $st->execute([$data['username'], $data['email']]);
        foreach ($st->fetchAll() as $row) {
            if (strcasecmp($row['username'], $data['username']) === 0) $errors[] = 'Tên đăng nhập đã có người sử dụng.';
            if (strcasecmp((string)$row['email'], $data['email']) === 0) $errors[] = 'Email này đã được đăng ký.';
        }
    }
    if (!$errors) {
        $pdo->prepare("INSERT INTO users (username, full_name, email, password_hash, role) VALUES (?, ?, ?, ?, 'user')")
            ->execute([$data['username'], $data['full_name'], $data['email'], password_hash($password, PASSWORD_DEFAULT)]);
        $st = $pdo->prepare('SELECT * FROM users WHERE id = ?');
        $st->execute([$pdo->lastInsertId()]);
        login_user($st->fetch());
        flash('success', 'Tạo tài khoản thành công. Chào mừng bạn đến với Di Sản Việt!');
        redirect(base_url('tai-khoan'));
    }
}

$pageTitle = 'Đăng ký';
require TEMPLATES . '/header.php';
?>
<section class="auth-wrap">
    <div class="auth-card" style="max-width:520px">
        <div class="top">
            <img src="<?= base_url('assets/img/logo.svg') ?>" alt="">
            <h1>Tạo tài khoản</h1>
            <p>Lưu di tích yêu thích và chia sẻ cảm nhận của bạn</p>
        </div>
        <form method="post" novalidate>
            <?= csrf_field() ?>
            <?php if ($errors): ?>
                <div class="alert alert-danger py-2"><ul class="mb-0 ps-3"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <div class="mb-3">
                <label class="form-label">Họ và tên</label>
                <div class="input-icon"><i class="bi bi-person-vcard"></i>
                    <input type="text" name="full_name" class="form-control" value="<?= e($data['full_name']) ?>" required>
                </div>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label class="form-label">Tên đăng nhập</label>
                    <div class="input-icon"><i class="bi bi-person"></i>
                        <input type="text" name="username" class="form-control" value="<?= e($data['username']) ?>" required>
                    </div>
                </div>
                <div class="col-sm-6">
                    <label class="form-label">Email</label>
                    <div class="input-icon"><i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="form-control" value="<?= e($data['email']) ?>" required>
                    </div>
                </div>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <label class="form-label">Mật khẩu</label>
                    <div class="input-icon"><i class="bi bi-lock"></i>
                        <input type="password" name="password" class="form-control" required minlength="6">
                    </div>
                </div>
                <div class="col-sm-6">
                    <label class="form-label">Nhập lại mật khẩu</label>
                    <div class="input-icon"><i class="bi bi-shield-lock"></i>
                        <input type="password" name="confirm" class="form-control" required>
                    </div>
                </div>
            </div>
            <button class="btn btn-bronze w-100 py-2">Đăng ký</button>
            <p class="text-center mt-3 mb-0 small">Đã có tài khoản? <a href="<?= base_url('dang-nhap') ?>" class="fw-semibold">Đăng nhập</a></p>
        </form>
    </div>
</section>
<?php require TEMPLATES . '/footer.php'; ?>
