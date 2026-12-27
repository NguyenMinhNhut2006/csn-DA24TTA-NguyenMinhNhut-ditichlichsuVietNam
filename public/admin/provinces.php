<?php
require_once __DIR__ . '/../../src/bootstrap.php';
require_admin();

$kinds = ['Thành phố', 'Tỉnh'];
$regionList = ['Miền Bắc', 'Miền Trung – Tây Nguyên', 'Miền Nam'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);
    $name   = trim($_POST['name'] ?? '');
    $kind   = in_array($_POST['kind'] ?? '', $kinds, true) ? $_POST['kind'] : 'Tỉnh';
    $region = in_array($_POST['region'] ?? '', $regionList, true) ? $_POST['region'] : null;
    $merged = trim($_POST['merged_from'] ?? '') ?: null;

    try {
        if ($action === 'add' && $name !== '') {
            $pdo->prepare('INSERT INTO provinces (name, kind, region, merged_from) VALUES (?, ?, ?, ?)')
                ->execute([$name, $kind, $region, $merged]);
            flash('success', "Đã thêm “{$name}”.");
        } elseif ($action === 'update' && $name !== '') {
            $pdo->prepare('UPDATE provinces SET name = ?, kind = ?, region = ?, merged_from = ? WHERE id = ?')
                ->execute([$name, $kind, $region, $merged, $id]);
            flash('success', 'Đã lưu “' . $name . '”.');
        } elseif ($action === 'delete') {
            $pdo->prepare('DELETE FROM provinces WHERE id = ?')->execute([$id]);
            flash('success', 'Đã xóa tỉnh/thành.');
        }
    } catch (PDOException $ex) {
        flash('danger', $action !== 'delete'
            ? 'Tên tỉnh/thành này đã tồn tại.'
            : 'Không thể xóa vì vẫn còn di tích thuộc tỉnh/thành này.');
    }
    redirect(base_url('quan-tri/tinh-thanh'));
}

$rows = $pdo->query('SELECT p.*, COUNT(s.id) AS total FROM provinces p
                     LEFT JOIN heritage_sites s ON s.province_id = p.id
                     GROUP BY p.id ORDER BY p.sort_order, p.name')->fetchAll();
$cities = count(array_filter($rows, fn($r) => $r['kind'] === 'Thành phố'));
$withSites = count(array_filter($rows, fn($r) => $r['total'] > 0));

$select = function (string $name, array $options, ?string $value, string $empty = '') {
    $html = '<select name="' . $name . '" class="form-select form-select-sm">';
    if ($empty !== '') $html .= '<option value="">' . e($empty) . '</option>';
    foreach ($options as $o) {
        $html .= '<option' . ($o === $value ? ' selected' : '') . '>' . e($o) . '</option>';
    }
    return $html . '</select>';
};

$pageTitle = 'Tỉnh / Thành phố';
$activeMenu = 'provinces';
require TEMPLATES . '/admin_header.php';
?>
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="stat-card"><i class="bi bi-map"></i><b><?= count($rows) ?></b><span>Tỉnh thành</span></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card c2"><i class="bi bi-buildings"></i><b><?= $cities ?></b><span>Thành phố trực thuộc TW</span></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card c3"><i class="bi bi-tree"></i><b><?= count($rows) - $cities ?></b><span>Tỉnh</span></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card c4"><i class="bi bi-pin-map"></i><b><?= $withSites ?></b><span>Nơi đã có di tích</span></div></div>
</div>

<div class="row g-4">
    <div class="col-xl-3">
        <div class="box">
            <div class="box-head"><h2>Thêm tỉnh / thành</h2></div>
            <form class="box-body" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <label class="form-label">Tên</label>
                <input type="text" name="name" class="form-control mb-2" required maxlength="100">
                <label class="form-label">Loại</label>
                <div class="mb-2"><?= $select('kind', $kinds, 'Tỉnh') ?></div>
                <label class="form-label">Miền</label>
                <div class="mb-2"><?= $select('region', $regionList, null, '— Chọn miền —') ?></div>
                <label class="form-label">Hợp nhất từ các tỉnh cũ</label>
                <input type="text" name="merged_from" class="form-control mb-3" placeholder="VD: Vĩnh Long, Bến Tre, Trà Vinh" maxlength="255">
                <button class="btn btn-bronze w-100"><i class="bi bi-plus-lg me-1"></i>Thêm</button>
            </form>
        </div>
        <p class="small text-secondary mt-3">
            <i class="bi bi-info-circle me-1"></i>Danh sách đã có sẵn đủ 34 tỉnh thành theo sắp xếp hành chính từ 01/7/2025.
        </p>
    </div>
    <div class="col-xl-9">
        <div class="box">
            <div class="box-head">
                <h2>Danh sách <span class="pill pill-gold"><?= count($rows) ?></span></h2>
                <input type="search" id="pvFilter" class="form-control form-control-sm" style="width:220px" placeholder="Lọc nhanh…">
            </div>
            <div class="table-responsive">
                <table class="table table-heritage" id="pvTable">
                    <thead><tr><th>Tên</th><th>Loại</th><th>Miền</th><th>Hợp nhất từ</th><th class="text-center">Di tích</th><th class="text-end">Thao tác</th></tr></thead>
                    <tbody>
                    <?php foreach ($rows as $r): $fid = 'pv' . $r['id']; ?>
                        <tr>
                            <td style="min-width:150px">
                                <form id="<?= $fid ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="update"><input type="hidden" name="id" value="<?= $r['id'] ?>"></form>
                                <input form="<?= $fid ?>" type="text" name="name" value="<?= e($r['name']) ?>" class="form-control form-control-sm fw-semibold" required maxlength="100">
                            </td>
                            <td style="min-width:160px"><?= str_replace('<select ', '<select form="' . $fid . '" ', $select('kind', $kinds, $r['kind'])) ?></td>
                            <td style="min-width:190px"><?= str_replace('<select ', '<select form="' . $fid . '" ', $select('region', $regionList, $r['region'], '—')) ?></td>
                            <td style="min-width:220px"><input form="<?= $fid ?>" type="text" name="merged_from" value="<?= e($r['merged_from']) ?>" class="form-control form-control-sm" placeholder="Giữ nguyên" maxlength="255"></td>
                            <td class="text-center"><a href="<?= base_url('quan-tri/di-tich?tinh=' . $r['id']) ?>" class="pill <?= $r['total'] ? 'pill-red' : 'pill-gold' ?>"><?= (int)$r['total'] ?></a></td>
                            <td class="text-end text-nowrap">
                                <button form="<?= $fid ?>" class="btn btn-icon btn-outline-bronze" title="Lưu"><i class="bi bi-check2"></i></button>
                                <?php if ((int)$r['total'] === 0): ?>
                                    <form method="post" class="d-inline" data-confirm="Xóa “<?= e($r['name']) ?>”?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                        <button class="btn btn-icon btn-outline-danger" title="Xóa"><i class="bi bi-trash"></i></button>
                                    </form>
                                <?php else: ?>
                                    <span class="btn btn-icon btn-outline-secondary disabled" title="Còn di tích, không thể xóa"><i class="bi bi-lock"></i></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('pvFilter').addEventListener('input', function () {
    const q = this.value.trim().toLowerCase();
    document.querySelectorAll('#pvTable tbody tr').forEach(tr => {
        const text = [...tr.querySelectorAll('input[type=text]')].map(i => i.value).join(' ').toLowerCase();
        tr.style.display = !q || text.includes(q) ? '' : 'none';
    });
});
</script>
<?php require TEMPLATES . '/admin_footer.php'; ?>
