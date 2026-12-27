<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $id = (int)($_POST['id'] ?? 0);

    try {
        if ($action === 'add' && $name !== '') {
            $pdo->prepare('INSERT INTO heritage_types (name, description) VALUES (?, ?)')->execute([$name, $desc ?: null]);
            flash('success', "Đã thêm loại “{$name}”.");
        } elseif ($action === 'update' && $name !== '') {
            $pdo->prepare('UPDATE heritage_types SET name = ?, description = ? WHERE id = ?')->execute([$name, $desc ?: null, $id]);
            flash('success', 'Đã cập nhật loại di tích.');
        } elseif ($action === 'delete') {
            $pdo->prepare('DELETE FROM heritage_types WHERE id = ?')->execute([$id]);
            flash('success', 'Đã xóa loại di tích.');
        }
    } catch (PDOException $ex) {
        flash('danger', $action !== 'delete' ? 'Tên loại di tích này đã tồn tại.' : 'Không thể xóa vì vẫn còn di tích thuộc loại này.');
    }
    redirect(base_url('quan-tri/loai-di-tich'));
}

$rows = $pdo->query('SELECT t.*, COUNT(s.id) AS total FROM heritage_types t
                     LEFT JOIN heritage_sites s ON s.type_id = t.id GROUP BY t.id ORDER BY t.name')->fetchAll();

$pageTitle = 'Loại di tích';
$activeMenu = 'types';
require TEMPLATES . '/admin_header.php';
?>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="box">
            <div class="box-head"><h2>Thêm loại di tích</h2></div>
            <form class="box-body" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <label class="form-label">Tên loại</label>
                <input type="text" name="name" class="form-control mb-3" placeholder="VD: Di tích khảo cổ học" required maxlength="100">
                <label class="form-label">Mô tả ngắn</label>
                <textarea name="description" class="form-control mb-3" rows="3" maxlength="500"></textarea>
                <button class="btn btn-bronze w-100"><i class="bi bi-plus-lg me-1"></i>Thêm</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3">
            <?php foreach ($rows as $r): ?>
                <div class="col-md-6">
                    <div class="box h-100">
                        <form method="post" class="box-body">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="nav-avatar" style="background:var(--lacquer);color:var(--gold)"><i class="bi <?= type_icon($r['name']) ?>"></i></span>
                                <input type="text" name="name" value="<?= e($r['name']) ?>" class="form-control fw-semibold" required maxlength="100">
                            </div>
                            <textarea name="description" class="form-control form-control-sm mb-3" rows="2" maxlength="500" placeholder="Mô tả ngắn…"><?= e($r['description']) ?></textarea>
                            <div class="d-flex align-items-center gap-2">
                                <a href="<?= base_url('quan-tri/di-tich?loai=' . $r['id']) ?>" class="pill pill-gold me-auto"><?= (int)$r['total'] ?> di tích</a>
                                <button class="btn btn-sm btn-outline-bronze"><i class="bi bi-check2 me-1"></i>Lưu</button>
                                <?php if ((int)$r['total'] === 0): ?>
                                    <button class="btn btn-sm btn-outline-danger" name="action" value="delete" formnovalidate
                                            onclick="return confirm(<?= e(json_encode('Xóa loại “' . $r['name'] . '”?', JSON_UNESCAPED_UNICODE)) ?>)"><i class="bi bi-trash"></i></button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php require TEMPLATES . '/admin_footer.php'; ?>
