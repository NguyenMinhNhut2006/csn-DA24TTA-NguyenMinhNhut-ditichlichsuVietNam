<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_admin();

$meId = current_user()['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id === $meId && in_array($action, ['role', 'delete'], true)) {
        flash('warning', 'Bạn không thể tự đổi quyền hoặc xóa chính tài khoản đang đăng nhập.');
    } elseif ($action === 'role') {
        $role = ($_POST['role'] ?? '') === 'admin' ? 'admin' : 'user';
        $pdo->prepare('UPDATE users SET role = ? WHERE id = ?')->execute([$role, $id]);
        flash('success', $role === 'admin' ? 'Đã cấp quyền quản trị.' : 'Đã chuyển về thành viên thường.');
    } elseif ($action === 'reset') {
        $newPass = substr(str_shuffle('abcdefghjkmnpqrstuvwxyz23456789'), 0, 8);
        $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([password_hash($newPass, PASSWORD_DEFAULT), $id]);
        flash('success', "Mật khẩu mới của tài khoản là: $newPass  (hãy gửi cho người dùng và đề nghị đổi lại)");
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
        flash('success', 'Đã xóa tài khoản cùng các bình luận và mục yêu thích của người này.');
    }
    redirect(base_url('quan-tri/nguoi-dung?' . http_build_query(array_intersect_key($_GET, ['tu-khoa' => 1, 'vai-tro' => 1]))));
}

$q = trim($_GET['tu-khoa'] ?? '');
$role = ['quan-tri' => 'admin', 'thanh-vien' => 'user'][$_GET['vai-tro'] ?? ''] ?? '';
$where = ['1'];
$params = [];
if ($q !== '') { $where[] = '(u.username LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)'; array_push($params, "%$q%", "%$q%", "%$q%"); }
if (in_array($role, ['admin', 'user'], true)) { $where[] = 'u.role = ?'; $params[] = $role; }

$st = $pdo->prepare('SELECT u.*,
        (SELECT COUNT(*) FROM favorites f WHERE f.user_id = u.id) AS favs,
        (SELECT COUNT(*) FROM comments c WHERE c.user_id = u.id) AS cmts
        FROM users u WHERE ' . implode(' AND ', $where) . ' ORDER BY u.role = "admin" DESC, u.created_at DESC');
$st->execute($params);
$users = $st->fetchAll();

$pageTitle = 'Người dùng';
$activeMenu = 'users';
require TEMPLATES . '/admin_header.php';
?>
<div class="box">
    <div class="box-head">
        <h2>Tài khoản <span class="pill pill-gold"><?= count($users) ?></span></h2>
        <form class="d-flex gap-2" method="get">
            <input type="text" name="tu-khoa" value="<?= e($q) ?>" class="form-control form-control-sm" placeholder="Tên, tài khoản, email…" style="width:220px">
            <select name="vai-tro" class="form-select form-select-sm" style="width:auto">
                <option value="">Mọi vai trò</option>
                <option value="quan-tri" <?= $role === 'admin' ? 'selected' : '' ?>>Quản trị</option>
                <option value="thanh-vien" <?= $role === 'user' ? 'selected' : '' ?>>Thành viên</option>
            </select>
            <button class="btn btn-sm btn-bronze px-3"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-heritage">
            <thead><tr><th>Người dùng</th><th>Email</th><th class="text-center">Yêu thích</th><th class="text-center">Bình luận</th><th>Ngày tham gia</th><th>Vai trò</th><th class="text-end">Thao tác</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): $isMe = (int)$u['id'] === $meId; ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="nav-avatar"><?= e(initials($u['full_name'] ?: $u['username'])) ?></span>
                            <div class="lh-sm">
                                <b><?= e($u['full_name'] ?: $u['username']) ?></b> <?php if ($isMe): ?><span class="pill pill-green">Bạn</span><?php endif; ?><br>
                                <small class="text-secondary">@<?= e($u['username']) ?></small>
                            </div>
                        </div>
                    </td>
                    <td><?= $u['email'] ? e($u['email']) : '<span class="text-secondary">—</span>' ?></td>
                    <td class="text-center"><?= (int)$u['favs'] ?></td>
                    <td class="text-center"><?= (int)$u['cmts'] ?></td>
                    <td><?= format_date($u['created_at']) ?></td>
                    <td>
                        <?php if ($isMe): ?>
                            <span class="pill pill-red">Quản trị</span>
                        <?php else: ?>
                            <form method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="role">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <select name="role" class="form-select form-select-sm" style="width:auto" onchange="this.form.submit()">
                                    <option value="user" <?= $u['role'] !== 'admin' ? 'selected' : '' ?>>Thành viên</option>
                                    <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Quản trị</option>
                                </select>
                            </form>
                        <?php endif; ?>
                    </td>
                    <td class="text-end text-nowrap">
                        <form method="post" class="d-inline" data-confirm="Đặt lại mật khẩu cho @<?= e($u['username']) ?>?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="reset">
                            <input type="hidden" name="id" value="<?= $u['id'] ?>">
                            <button class="btn btn-icon btn-outline-secondary" title="Đặt lại mật khẩu"><i class="bi bi-key"></i></button>
                        </form>
                        <?php if (!$isMe): ?>
                            <form method="post" class="d-inline" data-confirm="Xóa tài khoản @<?= e($u['username']) ?>? Toàn bộ bình luận và mục yêu thích của họ cũng sẽ bị xóa.">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                <button class="btn btn-icon btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?><tr><td colspan="7" class="text-center text-secondary py-5">Không có tài khoản phù hợp.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require TEMPLATES . '/admin_footer.php'; ?>
