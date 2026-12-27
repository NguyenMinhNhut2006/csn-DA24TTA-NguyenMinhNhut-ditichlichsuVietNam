<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_admin();

/* ---------- Thao tác: xóa / bật tắt nổi bật ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $st = $pdo->prepare('SELECT thumbnail FROM heritage_sites WHERE id = ?');
        $st->execute([$id]);
        $thumb = $st->fetchColumn();
        $imgs = $pdo->prepare('SELECT filename FROM heritage_images WHERE site_id = ?');
        $imgs->execute([$id]);
        $files = $imgs->fetchAll(PDO::FETCH_COLUMN);

        $pdo->prepare('DELETE FROM heritage_sites WHERE id = ?')->execute([$id]);
        delete_upload($thumb ?: null);
        foreach ($files as $f) {
            delete_upload($f);
        }
        flash('success', 'Đã xóa di tích.');
    } elseif ($action === 'toggle_featured') {
        $pdo->prepare('UPDATE heritage_sites SET is_featured = 1 - is_featured WHERE id = ?')->execute([$id]);
        flash('success', 'Đã cập nhật trạng thái nổi bật.');
    }
    redirect(base_url('quan-tri/di-tich?' . http_build_query(array_intersect_key($_GET, array_flip(['tu-khoa', 'loai', 'tinh'])))));
}

/* ---------- Danh sách + lọc ---------- */
$q = trim($_GET['tu-khoa'] ?? '');
$type = (int)($_GET['loai'] ?? 0);
$province = (int)($_GET['tinh'] ?? 0);
$where = ['1'];
$params = [];
if ($q !== '') { $where[] = '(s.name LIKE ? OR s.address LIKE ?)'; array_push($params, "%$q%", "%$q%"); }
if ($type) { $where[] = 's.type_id = ?'; $params[] = $type; }
if ($province) { $where[] = 's.province_id = ?'; $params[] = $province; }

$st = $pdo->prepare(site_query(implode(' AND ', $where), 's.id DESC'));
$st->execute($params);
$sites = $st->fetchAll();

$types = $pdo->query('SELECT * FROM heritage_types ORDER BY name')->fetchAll();
$provinces = all_provinces($pdo);

$pageTitle = 'Quản lý di tích';
$activeMenu = 'sites';
$topAction = '<a href="' . base_url('quan-tri/them-di-tich') . '" class="btn btn-bronze btn-sm"><i class="bi bi-plus-lg me-1"></i>Thêm di tích</a>';
require TEMPLATES . '/admin_header.php';
?>

<div class="box">
    <div class="box-head">
        <h2>Danh sách di tích <span class="pill pill-gold"><?= count($sites) ?></span></h2>
        <form class="d-flex flex-wrap gap-2" method="get">
            <input type="text" name="tu-khoa" value="<?= e($q) ?>" class="form-control form-control-sm" placeholder="Tìm theo tên, địa chỉ…" style="width:200px">
            <select name="tinh" class="form-select form-select-sm" style="width:auto">
                <option value="">Mọi tỉnh</option>
                <?= province_options($pdo, $province) ?>
            </select>
            <select name="loai" class="form-select form-select-sm" style="width:auto">
                <option value="">Mọi loại hình</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= $type === (int)$t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-bronze px-3"><i class="bi bi-search"></i></button>
            <?php if ($q || $type || $province): ?><a href="<?= base_url('quan-tri/di-tich') ?>" class="btn btn-sm btn-outline-bronze">Bỏ lọc</a><?php endif; ?>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-heritage">
            <thead>
                <tr><th>Di tích</th><th>Tỉnh / Thành</th><th>Loại hình</th><th class="text-center">Lượt xem</th><th class="text-center">Nổi bật</th><th class="text-end">Thao tác</th></tr>
            </thead>
            <tbody>
            <?php foreach ($sites as $s): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="thumb-sm"><?= site_cover($s) ?></div>
                            <div>
                                <a class="fw-semibold text-dark" href="<?= base_url('quan-tri/sua-di-tich?id=' . $s['id']) ?>"><?= e($s['name']) ?></a>
                                <div class="small text-secondary">#<?= $s['id'] ?> · cập nhật <?= format_date($s['updated_at']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= e($s['province_name']) ?></td>
                    <td><span class="pill pill-gold"><i class="bi <?= type_icon($s['type_name']) ?> me-1"></i><?= e($s['type_name']) ?></span></td>
                    <td class="text-center"><?= number_format((int)$s['views'], 0, ',', '.') ?></td>
                    <td class="text-center">
                        <form method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="toggle_featured">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button class="btn btn-link p-0 fs-5" title="Bật/tắt nổi bật" style="color:var(--gold)">
                                <i class="bi <?= $s['is_featured'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                            </button>
                        </form>
                    </td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-icon btn-outline-secondary" href="<?= site_url($s) ?>" target="_blank" title="Xem"><i class="bi bi-eye"></i></a>
                        <a class="btn btn-icon btn-outline-bronze" href="<?= base_url('quan-tri/sua-di-tich?id=' . $s['id']) ?>" title="Sửa"><i class="bi bi-pencil"></i></a>
                        <form method="post" class="d-inline" data-confirm="Xóa vĩnh viễn di tích “<?= e($s['name']) ?>” cùng toàn bộ ảnh và bình luận?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= $s['id'] ?>">
                            <button class="btn btn-icon btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$sites): ?>
                <tr><td colspan="6" class="text-center text-secondary py-5">Không có di tích nào phù hợp.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require TEMPLATES . '/admin_footer.php'; ?>
