<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($action === 'toggle') {
        $pdo->prepare('UPDATE comments SET is_hidden = 1 - is_hidden WHERE id = ?')->execute([$id]);
        flash('success', 'Đã thay đổi trạng thái hiển thị.');
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM comments WHERE id = ?')->execute([$id]);
        flash('success', 'Đã xóa bình luận.');
    }
    redirect(base_url('quan-tri/binh-luan?' . http_build_query(array_intersect_key($_GET, ['trang-thai' => 1, 'tu-khoa' => 1]))));
}

$status = $_GET['trang-thai'] ?? '';
$q = trim($_GET['tu-khoa'] ?? '');
$where = ['1'];
$params = [];
if ($status === 'dang-hien') $where[] = 'c.is_hidden = 0';
if ($status === 'dang-an')  $where[] = 'c.is_hidden = 1';
if ($q !== '') { $where[] = '(c.content LIKE ? OR s.name LIKE ? OR u.username LIKE ?)'; array_push($params, "%$q%", "%$q%", "%$q%"); }

$st = $pdo->prepare('SELECT c.*, u.username, u.full_name, s.name AS site_name FROM comments c
                     JOIN users u ON u.id = c.user_id JOIN heritage_sites s ON s.id = c.site_id
                     WHERE ' . implode(' AND ', $where) . ' ORDER BY c.created_at DESC');
$st->execute($params);
$comments = $st->fetchAll();

$pageTitle = 'Bình luận';
$activeMenu = 'comments';
require TEMPLATES . '/admin_header.php';
?>
<div class="box">
    <div class="box-head">
        <h2>Cảm nhận của du khách <span class="pill pill-gold"><?= count($comments) ?></span></h2>
        <form class="d-flex gap-2" method="get">
            <input type="text" name="tu-khoa" value="<?= e($q) ?>" class="form-control form-control-sm" placeholder="Nội dung, di tích, tài khoản…" style="width:220px">
            <select name="trang-thai" class="form-select form-select-sm" style="width:auto">
                <option value="">Tất cả</option>
                <option value="dang-hien" <?= $status === 'dang-hien' ? 'selected' : '' ?>>Đang hiện</option>
                <option value="dang-an" <?= $status === 'dang-an' ? 'selected' : '' ?>>Đang ẩn</option>
            </select>
            <button class="btn btn-sm btn-bronze px-3"><i class="bi bi-search"></i></button>
        </form>
    </div>
    <div class="box-body py-2">
        <?php foreach ($comments as $c): ?>
            <div class="comment" style="<?= $c['is_hidden'] ? 'opacity:.6' : '' ?>">
                <div class="avatar"><?= e(initials($c['full_name'] ?: $c['username'])) ?></div>
                <div class="flex-fill">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <div>
                            <b><?= e($c['full_name'] ?: $c['username']) ?></b>
                            <span class="text-secondary small">@<?= e($c['username']) ?> về</span>
                            <a href="<?= site_url(['id' => $c['site_id'], 'name' => $c['site_name']]) ?>#binh-luan" target="_blank"><?= e($c['site_name']) ?></a>
                            <?php if ($c['is_hidden']): ?><span class="pill pill-gray ms-1">Đang ẩn</span><?php endif; ?>
                        </div>
                        <span class="time"><?= date('d/m/Y H:i', strtotime($c['created_at'])) ?></span>
                    </div>
                    <?php if ($c['rating']): ?><?= stars((float)$c['rating']) ?><?php endif; ?>
                    <p><?= e($c['content']) ?></p>
                    <div class="d-flex gap-2 mt-2">
                        <form method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button class="btn btn-sm btn-outline-bronze"><i class="bi <?= $c['is_hidden'] ? 'bi-eye' : 'bi-eye-slash' ?> me-1"></i><?= $c['is_hidden'] ? 'Hiện lại' : 'Ẩn' ?></button>
                        </form>
                        <form method="post" data-confirm="Xóa vĩnh viễn bình luận này?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash me-1"></i>Xóa</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (!$comments): ?><p class="text-center text-secondary py-5 mb-0">Chưa có bình luận nào.</p><?php endif; ?>
    </div>
</div>
<?php require TEMPLATES . '/admin_footer.php'; ?>
