<?php
require_once __DIR__ . '/../src/bootstrap.php';
require_login();

$uid = current_user()['id'];
$tab = $_GET['muc'] ?? 'yeu-thich';
$tabs = [
    'yeu-thich' => ['bi-heart', 'Di tích yêu thích'],
    'binh-luan' => ['bi-chat-square-text', 'Cảm nhận của tôi'],
    'thong-tin' => ['bi-person-gear', 'Thông tin cá nhân'],
    'mat-khau'  => ['bi-shield-lock', 'Đổi mật khẩu'],
];
if (!isset($tabs[$tab])) {
    $tab = 'yeu-thich';
}
$self = base_url('tai-khoan?muc=' . $tab);

$st = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$st->execute([$uid]);
$me = $st->fetch();
if (!$me) { // tài khoản đã bị xóa
    logout_user();
    redirect(base_url('dang-nhap'));
}

/* ---------- Xử lý form ---------- */
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'remove_favorite') {
        $pdo->prepare('DELETE FROM favorites WHERE user_id = ? AND site_id = ?')->execute([$uid, (int)$_POST['site_id']]);
        flash('info', 'Đã bỏ di tích khỏi danh sách yêu thích.');
        redirect($self);
    }
    if ($action === 'delete_comment') {
        $pdo->prepare('DELETE FROM comments WHERE id = ? AND user_id = ?')->execute([(int)$_POST['comment_id'], $uid]);
        flash('info', 'Đã xóa cảm nhận.');
        redirect($self);
    }
    if ($action === 'profile') {
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        if (mb_strlen($fullName) < 2) $errors[] = 'Vui lòng nhập họ tên.';
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email không hợp lệ.';
        if (!$errors && $email !== '') {
            $chk = $pdo->prepare('SELECT 1 FROM users WHERE email = ? AND id <> ?');
            $chk->execute([$email, $uid]);
            if ($chk->fetch()) $errors[] = 'Email này đã được tài khoản khác sử dụng.';
        }
        if (!$errors) {
            $pdo->prepare('UPDATE users SET full_name = ?, email = ? WHERE id = ?')->execute([$fullName, $email ?: null, $uid]);
            $_SESSION['user']['full_name'] = $fullName;
            flash('success', 'Đã cập nhật thông tin cá nhân.');
            redirect($self);
        }
    }
    if ($action === 'password') {
        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        if (!password_verify($old, $me['password_hash'])) $errors[] = 'Mật khẩu hiện tại không đúng.';
        if (strlen($new) < 6) $errors[] = 'Mật khẩu mới cần ít nhất 6 ký tự.';
        if ($new !== ($_POST['confirm'] ?? '')) $errors[] = 'Mật khẩu nhập lại không khớp.';
        if (!$errors) {
            $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $uid]);
            flash('success', 'Đổi mật khẩu thành công.');
            redirect($self);
        }
    }
}

/* ---------- Dữ liệu ---------- */
$counts = $pdo->prepare('SELECT (SELECT COUNT(*) FROM favorites WHERE user_id = ?) AS favs,
                                (SELECT COUNT(*) FROM comments WHERE user_id = ?) AS cmts');
$counts->execute([$uid, $uid]);
$counts = $counts->fetch();

$favorites = $myComments = [];
if ($tab === 'yeu-thich') {
    $st = $pdo->prepare(site_query('s.id IN (SELECT site_id FROM favorites WHERE user_id = ?)', 's.name'));
    $st->execute([$uid]);
    $favorites = $st->fetchAll();
} elseif ($tab === 'binh-luan') {
    $st = $pdo->prepare('SELECT c.*, s.name AS site_name FROM comments c JOIN heritage_sites s ON s.id = c.site_id
                         WHERE c.user_id = ? ORDER BY c.created_at DESC');
    $st->execute([$uid]);
    $myComments = $st->fetchAll();
}

$pageTitle = 'Trang cá nhân';
require TEMPLATES . '/header.php';
?>
<section class="page-head">
    <img class="arch-bg" src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">
    <div class="container">
        <div class="crumbs"><a href="<?= base_url() ?>">Trang chủ</a> <span>/ Tài khoản</span></div>
        <h1>Xin chào, <?= e($me['full_name'] ?: $me['username']) ?></h1>
        <p>Nơi lưu giữ hành trình khám phá di sản của riêng bạn.</p>
    </div>
</section>

<section class="section pt-5">
    <div class="container">
        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="panel profile-card mb-3">
                    <div class="avatar-lg"><?= e(initials($me['full_name'] ?: $me['username'])) ?></div>
                    <h4 class="mb-0"><?= e($me['full_name'] ?: $me['username']) ?></h4>
                    <p class="text-secondary small mb-3">@<?= e($me['username']) ?> · Tham gia <?= format_date($me['created_at']) ?></p>
                    <div class="row g-2">
                        <div class="col-6"><div class="mini-stat"><b><?= (int)$counts['favs'] ?></b><span>Yêu thích</span></div></div>
                        <div class="col-6"><div class="mini-stat"><b><?= (int)$counts['cmts'] ?></b><span>Cảm nhận</span></div></div>
                    </div>
                    <?php if (is_admin()): ?>
                        <a href="<?= base_url('quan-tri') ?>" class="btn btn-gold btn-sm w-100 mt-3"><i class="bi bi-speedometer2 me-1"></i>Vào trang quản trị</a>
                    <?php endif; ?>
                </div>
                <div class="list-group account-nav">
                    <?php foreach ($tabs as $key => [$icon, $label]): ?>
                        <a href="?muc=<?= $key ?>" class="list-group-item list-group-item-action <?= $tab === $key ? 'active' : '' ?>">
                            <i class="bi <?= $icon ?>"></i> <?= $label ?>
                        </a>
                    <?php endforeach; ?>
                    <a href="<?= base_url('dang-xuat') ?>" class="list-group-item list-group-item-action text-danger"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a>
                </div>
            </aside>

            <div class="col-lg-9">
                <?php if ($errors): ?>
                    <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>

                <?php if ($tab === 'yeu-thich'): ?>
                    <div class="panel">
                        <h3><i class="bi bi-heart-fill text-danger me-2"></i>Di tích yêu thích</h3>
                        <?php if ($favorites): ?>
                            <div class="row g-4">
                                <?php foreach ($favorites as $s): ?>
                                    <div class="col-md-6 col-xl-4 d-flex flex-column">
                                        <?php include TEMPLATES . '/site_card.php'; ?>
                                        <form method="post" class="mt-2">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="remove_favorite">
                                            <input type="hidden" name="site_id" value="<?= $s['id'] ?>">
                                            <button class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-heartbreak me-1"></i>Bỏ yêu thích</button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="empty-state py-4">
                                <img src="<?= base_url('assets/img/chua-mot-cot.svg') ?>" alt="">
                                <p>Bạn chưa lưu di tích nào. Hãy bấm “Thêm vào yêu thích” ở trang chi tiết di tích.</p>
                                <a class="btn btn-bronze" href="<?= base_url('di-tich') ?>">Khám phá di tích</a>
                            </div>
                        <?php endif; ?>
                    </div>

                <?php elseif ($tab === 'binh-luan'): ?>
                    <div class="panel">
                        <h3><i class="bi bi-chat-square-text me-2"></i>Cảm nhận của tôi</h3>
                        <?php if ($myComments): ?>
                            <?php foreach ($myComments as $c): ?>
                                <div class="comment">
                                    <div class="avatar"><i class="bi bi-bank2"></i></div>
                                    <div class="flex-fill">
                                        <div class="d-flex flex-wrap justify-content-between gap-2">
                                            <a class="name" href="<?= site_url(['id' => $c['site_id'], 'name' => $c['site_name']]) ?>#binh-luan"><?= e($c['site_name']) ?></a>
                                            <span class="time"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></span>
                                        </div>
                                        <?php if ($c['rating']): ?><?= stars((float)$c['rating']) ?><?php endif; ?>
                                        <?php if ($c['is_hidden']): ?><span class="badge text-bg-secondary ms-1">Đã bị ẩn bởi quản trị viên</span><?php endif; ?>
                                        <p><?= e($c['content']) ?></p>
                                        <form method="post" class="mt-1" onsubmit="return confirm('Xóa cảm nhận này?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete_comment">
                                            <input type="hidden" name="comment_id" value="<?= $c['id'] ?>">
                                            <button class="btn btn-link btn-sm p-0 text-danger">Xóa</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-secondary mb-0">Bạn chưa viết cảm nhận nào.</p>
                        <?php endif; ?>
                    </div>

                <?php elseif ($tab === 'thong-tin'): ?>
                    <div class="panel">
                        <h3><i class="bi bi-person-gear me-2"></i>Thông tin cá nhân</h3>
                        <form method="post" style="max-width:520px">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="profile">
                            <div class="mb-3">
                                <label class="form-label">Tên đăng nhập</label>
                                <input type="text" class="form-control" value="<?= e($me['username']) ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Họ và tên</label>
                                <input type="text" name="full_name" class="form-control" value="<?= e($_POST['full_name'] ?? $me['full_name']) ?>" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? $me['email']) ?>">
                            </div>
                            <button class="btn btn-bronze">Lưu thay đổi</button>
                        </form>
                    </div>

                <?php else: ?>
                    <div class="panel">
                        <h3><i class="bi bi-shield-lock me-2"></i>Đổi mật khẩu</h3>
                        <form method="post" style="max-width:520px">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="password">
                            <div class="mb-3">
                                <label class="form-label">Mật khẩu hiện tại</label>
                                <input type="password" name="old_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Mật khẩu mới</label>
                                <input type="password" name="new_password" class="form-control" required minlength="6">
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Nhập lại mật khẩu mới</label>
                                <input type="password" name="confirm" class="form-control" required>
                            </div>
                            <button class="btn btn-bronze">Đổi mật khẩu</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php require TEMPLATES . '/footer.php'; ?>
