<?php
require_once __DIR__ . '/../src/bootstrap.php';

$rows = $pdo->query('SELECT p.*, COUNT(s.id) AS total FROM provinces p
                     LEFT JOIN heritage_sites s ON s.province_id = p.id
                     GROUP BY p.id ORDER BY p.sort_order, p.name')->fetchAll();

$regions = [];
$cities = $withSites = $merged = 0;
foreach ($rows as $r) {
    $regions[$r['region'] ?: 'Khác'][] = $r;
    $cities += $r['kind'] === 'Thành phố';
    $withSites += $r['total'] > 0;
    $merged += !empty($r['merged_from']);
}
$regionArt = ['Miền Bắc' => 'khue-van-cac', 'Miền Trung – Tây Nguyên' => 'ngo-mon', 'Miền Nam' => 'mai-dinh'];

$pageTitle = '34 tỉnh thành';
$activeNav = 'provinces';
require TEMPLATES . '/header.php';
?>
<section class="page-head">
    <img class="arch-bg" src="<?= base_url('assets/img/non-nuoc.svg') ?>" alt="">
    <div class="container">
        <div class="crumbs"><a href="<?= base_url() ?>">Trang chủ</a> <span>/ Tỉnh thành</span></div>
        <h1>Di tích khắp 34 tỉnh thành</h1>
        <p>Từ ngày 01/7/2025, cả nước có 34 đơn vị hành chính cấp tỉnh, gồm 6 thành phố trực thuộc Trung ương và 28 tỉnh.
           Chọn một tỉnh thành để xem các di tích thuộc địa phương đó.</p>
    </div>
</section>

<section class="pb-5">
    <div class="container">
        <div class="filter-bar">
            <div class="row g-3 align-items-center text-center">
                <div class="col-6 col-md-3"><div class="mini-stat"><b><?= count($rows) ?></b><span>Tỉnh thành</span></div></div>
                <div class="col-6 col-md-3"><div class="mini-stat"><b><?= $cities ?></b><span>Thành phố trực thuộc TW</span></div></div>
                <div class="col-6 col-md-3"><div class="mini-stat"><b><?= count($rows) - $cities ?></b><span>Tỉnh</span></div></div>
                <div class="col-6 col-md-3"><div class="mini-stat"><b><?= $withSites ?></b><span>Nơi đã có di tích trên web</span></div></div>
            </div>
            <div class="input-icon mt-3">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control" id="provinceSearch" placeholder="Gõ tên tỉnh mới hoặc tỉnh cũ, ví dụ: Trà Vinh, Bình Dương…">
            </div>
        </div>

        <?php foreach ($regions as $region => $list): ?>
            <div class="region-block mt-5" data-region>
                <div class="region-head">
                    <img src="<?= base_url('assets/img/' . ($regionArt[$region] ?? 'mai-dinh') . '.svg') ?>" alt="">
                    <div>
                        <h2><?= e($region) ?></h2>
                        <span><?= count($list) ?> tỉnh thành · <?= array_sum(array_column($list, 'total')) ?> di tích</span>
                    </div>
                </div>
                <div class="row g-3">
                    <?php foreach ($list as $p): ?>
                        <div class="col-sm-6 col-lg-4 col-xl-3" data-province="<?= e(mb_strtolower($p['name'] . ' ' . $p['merged_from'] . ' ' . slugify($p['name'] . ' ' . $p['merged_from']))) ?>">
                            <a class="province-card <?= $p['total'] ? 'has-sites' : '' ?>" href="<?= url('di-tich', ['tinh' => $p['id']]) ?>">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <span class="kind"><?= e($p['kind']) ?></span>
                                        <h3><?= e($p['name']) ?></h3>
                                    </div>
                                    <span class="count" title="Số di tích"><?= (int)$p['total'] ?></span>
                                </div>
                                <p>
                                    <?php if ($p['merged_from']): ?>
                                        <i class="bi bi-diagram-3 me-1"></i>Hợp nhất từ: <?= e($p['merged_from']) ?>
                                    <?php else: ?>
                                        <i class="bi bi-check2-circle me-1"></i>Giữ nguyên, không sáp nhập
                                    <?php endif; ?>
                                </p>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <p class="text-secondary small mt-4 mb-0">
            <i class="bi bi-info-circle me-1"></i>Theo Nghị quyết số 202/2025/QH15 của Quốc hội về sắp xếp đơn vị hành chính cấp tỉnh, có hiệu lực từ ngày 01/7/2025.
        </p>
    </div>
</section>

<script>
// Lọc nhanh tỉnh thành (gõ có dấu hoặc không dấu đều được)
document.getElementById('provinceSearch').addEventListener('input', function () {
    const q = this.value.trim().toLowerCase();
    document.querySelectorAll('[data-province]').forEach(el => {
        el.style.display = !q || el.dataset.province.includes(q) ? '' : 'none';
    });
    document.querySelectorAll('[data-region]').forEach(b => {
        b.style.display = [...b.querySelectorAll('[data-province]')].some(el => el.style.display !== 'none') ? '' : 'none';
    });
});
</script>
<?php require TEMPLATES . '/footer.php'; ?>
