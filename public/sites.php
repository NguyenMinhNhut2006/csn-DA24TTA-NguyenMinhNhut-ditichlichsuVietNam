<?php
require_once __DIR__ . '/../src/bootstrap.php';

$q        = trim($_GET['tu-khoa'] ?? '');
$province = (int)($_GET['tinh'] ?? 0);
$type     = (int)($_GET['loai'] ?? 0);
$featured = !empty($_GET['noi-bat']);
$sort     = $_GET['sap-xep'] ?? 'moi-nhat';
$page     = max(1, (int)($_GET['trang'] ?? 1));
$perPage  = 9;

$where = ['1'];
$params = [];
if ($q !== '') {
    $where[] = '(s.name LIKE ? OR s.summary LIKE ? OR s.address LIKE ? OR p.name LIKE ?)';
    array_push($params, "%$q%", "%$q%", "%$q%", "%$q%");
}
if ($province) { $where[] = 's.province_id = ?'; $params[] = $province; }
if ($type)     { $where[] = 's.type_id = ?';     $params[] = $type; }
if ($featured) { $where[] = 's.is_featured = 1'; }
$whereSql = implode(' AND ', $where);

$orders = [
    'moi-nhat'  => 's.created_at DESC, s.id DESC',
    'ten-a-z'   => 's.name ASC',
    'xem-nhieu' => 's.views DESC, s.name',
    'danh-gia'  => 'avg_rating IS NULL, avg_rating DESC, rating_count DESC, s.views DESC',
];
$orderSql = $orders[$sort] ?? $orders['moi-nhat'];

$count = $pdo->prepare("SELECT COUNT(*) FROM heritage_sites s JOIN provinces p ON p.id = s.province_id WHERE $whereSql");
$count->execute($params);
$total = (int)$count->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$st = $pdo->prepare(site_query($whereSql, $orderSql, "$offset, $perPage"));
$st->execute($params);
$sites = $st->fetchAll();

$provinces = all_provinces($pdo);
$types     = $pdo->query('SELECT * FROM heritage_types ORDER BY name')->fetchAll();

$pageTitle = 'Danh sách di tích';
$activeNav = 'sites';
require TEMPLATES . '/header.php';
?>

<section class="page-head">
    <img class="arch-bg" src="<?= base_url('assets/img/ngo-mon.svg') ?>" alt="">
    <div class="container">
        <div class="crumbs"><a href="<?= base_url() ?>">Trang chủ</a> <span>/ Di tích</span></div>
        <h1><?= $featured ? 'Di tích nổi bật' : 'Kho tàng di tích Việt Nam' ?></h1>
        <p>Tra cứu theo tên, tỉnh thành hoặc loại hình để tìm hiểu về những chứng nhân của lịch sử.</p>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <form class="filter-bar row g-2 align-items-end" method="get">
            <div class="col-lg-4">
                <label class="form-label">Từ khóa</label>
                <input type="text" class="form-control" name="tu-khoa" value="<?= e($q) ?>" placeholder="Tên di tích, địa chỉ…">
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label">Tỉnh / Thành</label>
                <select name="tinh" class="form-select">
                    <option value="">Tất cả</option>
                    <?= province_options($pdo, $province) ?>
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label">Loại hình</label>
                <select name="loai" class="form-select">
                    <option value="">Tất cả</option>
                    <?php foreach ($types as $t): ?>
                        <option value="<?= $t['id'] ?>" <?= $type === (int)$t['id'] ? 'selected' : '' ?>><?= e($t['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <label class="form-label">Sắp xếp</label>
                <select name="sap-xep" class="form-select">
                    <option value="moi-nhat" <?= $sort === 'moi-nhat' ? 'selected' : '' ?>>Mới nhất</option>
                    <option value="xem-nhieu" <?= $sort === 'xem-nhieu' ? 'selected' : '' ?>>Xem nhiều</option>
                    <option value="danh-gia" <?= $sort === 'danh-gia' ? 'selected' : '' ?>>Đánh giá cao</option>
                    <option value="ten-a-z" <?= $sort === 'ten-a-z' ? 'selected' : '' ?>>Tên A–Z</option>
                </select>
            </div>
            <div class="col-6 col-lg-2 d-flex gap-2">
                <?php if ($featured): ?><input type="hidden" name="noi-bat" value="1"><?php endif; ?>
                <button class="btn btn-bronze flex-fill" type="submit"><i class="bi bi-funnel"></i> Lọc</button>
                <a class="btn btn-outline-bronze" href="<?= base_url('di-tich') ?>" title="Xóa bộ lọc"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>

        <p class="mt-4 mb-3 text-secondary">Tìm thấy <b class="text-dark"><?= $total ?></b> di tích<?= $q !== '' ? ' cho “' . e($q) . '”' : '' ?>.</p>

        <?php if ($sites): ?>
            <div class="row g-4">
                <?php foreach ($sites as $s): ?>
                    <div class="col-md-6 col-lg-4"><?php include TEMPLATES . '/site_card.php'; ?></div>
                <?php endforeach; ?>
            </div>
            <?= pagination($page, $totalPages) ?>
        <?php else: ?>
            <div class="empty-state">
                <img src="<?= base_url('assets/img/chua-mot-cot.svg') ?>" alt="">
                <h4 class="serif">Chưa tìm thấy di tích phù hợp</h4>
                <p>Hãy thử từ khóa khác hoặc bỏ bớt điều kiện lọc.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require TEMPLATES . '/footer.php'; ?>
