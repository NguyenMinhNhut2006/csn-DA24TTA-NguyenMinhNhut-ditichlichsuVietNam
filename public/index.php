<?php
require_once __DIR__ . '/../src/bootstrap.php';

$featured = $pdo->query(site_query('s.is_featured = 1', 's.updated_at DESC', '6'))->fetchAll();
$latest   = $pdo->query(site_query('1', 's.created_at DESC, s.id DESC', '4'))->fetchAll();

// Bảng xếp hạng: di tích được đánh giá cao nhất và được xem nhiều nhất
$topRated = $pdo->query(site_query(
    'EXISTS (SELECT 1 FROM comments c WHERE c.site_id = s.id AND c.is_hidden = 0 AND c.rating IS NOT NULL)',
    'avg_rating DESC, rating_count DESC, s.views DESC', '5'))->fetchAll();
$topViewed = $pdo->query(site_query('s.views > 0', 's.views DESC, s.name', '5'))->fetchAll();
$types    = $pdo->query('SELECT t.*, (SELECT COUNT(*) FROM heritage_sites s WHERE s.type_id = t.id) AS total
                         FROM heritage_types t ORDER BY total DESC, t.name')->fetchAll();
$provinces = all_provinces($pdo);
$stats = $pdo->query('SELECT
        (SELECT COUNT(*) FROM heritage_sites) AS sites,
        (SELECT COUNT(*) FROM provinces) AS provinces,
        (SELECT COUNT(*) FROM heritage_types) AS types')->fetch();

// Số di tích theo từng tỉnh thành, nhóm theo miền
$siteCount = $pdo->query('SELECT province_id, COUNT(*) FROM heritage_sites GROUP BY province_id')->fetchAll(PDO::FETCH_KEY_PAIR);
$byRegion = [];
foreach ($provinces as $p) {
    $byRegion[$p['region'] ?: 'Khác'][] = $p + ['total' => (int)($siteCount[$p['id']] ?? 0)];
}

// Các mốc lịch sử tiêu biểu
$timeline = [
    ['~ TK VII TCN', 'Nhà nước Văn Lang', 'Các Vua Hùng dựng nước Văn Lang, nền văn hóa Đông Sơn với trống đồng rực rỡ ra đời.'],
    ['TK III TCN', 'Nhà nước Âu Lạc', 'An Dương Vương xây thành Cổ Loa, kỹ thuật quân sự và nỏ thần đi vào truyền thuyết.'],
    ['Năm 40', 'Khởi nghĩa Hai Bà Trưng', 'Trưng Trắc, Trưng Nhị phất cờ ở Mê Linh, giành lại độc lập sau hai thế kỷ Bắc thuộc.'],
    ['Năm 938', 'Chiến thắng Bạch Đằng', 'Ngô Quyền dùng cọc gỗ đánh tan quân Nam Hán, mở ra thời kỳ độc lập lâu dài.'],
    ['Năm 1010', 'Chiếu dời đô', 'Lý Thái Tổ dời đô từ Hoa Lư về Đại La, đổi tên thành Thăng Long.'],
    ['TK XIII', 'Ba lần thắng Nguyên Mông', 'Quân dân nhà Trần dưới sự chỉ huy của Trần Hưng Đạo ba lần đánh bại đế chế hùng mạnh.'],
    ['1418 – 1427', 'Khởi nghĩa Lam Sơn', 'Lê Lợi cùng Nguyễn Trãi lãnh đạo mười năm kháng chiến, “Bình Ngô đại cáo” vang dội.'],
    ['Năm 1789', 'Chiến thắng Ngọc Hồi – Đống Đa', 'Hoàng đế Quang Trung thần tốc ra Bắc, đại phá quân Thanh dịp Tết Kỷ Dậu.'],
    ['2/9/1945', 'Nước Việt Nam Dân chủ Cộng hòa', 'Chủ tịch Hồ Chí Minh đọc Tuyên ngôn Độc lập tại Quảng trường Ba Đình.'],
    ['7/5/1954', 'Chiến thắng Điện Biên Phủ', 'Chiến thắng “lừng lẫy năm châu, chấn động địa cầu” kết thúc kháng chiến chống Pháp.'],
    ['30/4/1975', 'Thống nhất đất nước', 'Chiến dịch Hồ Chí Minh toàn thắng, Bắc Nam sum họp một nhà.'],
];

$pageTitle = 'Trang chủ';
$activeNav = 'home';
require TEMPLATES . '/header.php';
?>

<!-- ============ HERO ============ -->
<section class="hero">
    <div class="hero-art">
        <img class="halo" src="<?= base_url('assets/img/trong-dong.svg') ?>" alt="">
        <img class="main" src="<?= base_url('assets/img/khue-van-cac.svg') ?>" alt="Khuê Văn Các">
    </div>
    <div class="flying-birds">
        <img src="<?= base_url('assets/img/chim-lac.svg') ?>" alt="">
        <img src="<?= base_url('assets/img/chim-lac.svg') ?>" alt="">
    </div>
    <div class="container position-relative">
        <div class="col-lg-8 col-xl-7">
            <span class="eyebrow"><img src="<?= base_url('assets/img/chim-lac.svg') ?>" alt="">Di sản văn hóa Việt Nam</span>
            <h1>Nghìn năm văn hiến,<br><em>muôn đời di sản</em></h1>
            <p class="lead">
                Hành trình ngược dòng thời gian qua những ngôi đền, tòa thành, chiến trường xưa và danh thắng
                đã chứng kiến bao thăng trầm của dân tộc từ thuở Vua Hùng dựng nước.
            </p>

            <form class="search-box" action="<?= base_url('di-tich') ?>" method="get">
                <input type="text" name="tu-khoa" placeholder="Tìm di tích, địa danh…" aria-label="Từ khóa">
                <select name="tinh" aria-label="Tỉnh/Thành">
                    <option value="">Mọi tỉnh thành</option>
                    <?= province_options($pdo) ?>
                </select>
                <button class="btn btn-gold" type="submit"><i class="bi bi-search"></i><span class="d-none d-sm-inline ms-1">Tìm kiếm</span></button>
            </form>

            <div class="hero-stats">
                <div><b data-count="<?= (int)$stats['sites'] ?>">0</b><span>Di tích</span></div>
                <div><b data-count="<?= (int)$stats['provinces'] ?>">0</b><span>Tỉnh thành</span></div>
                <div><b data-count="<?= (int)$stats['types'] ?>">0</b><span>Loại hình</span></div>
                <div><b>4000</b><span>Năm lịch sử</span></div>
            </div>
        </div>
    </div>
    <div class="hero-skyline"></div>
</section>
<div class="band-zigzag band-dark"></div>

<!-- ============ NỔI BẬT ============ -->
<section class="section">
    <div class="container">
        <div class="section-title reveal">
            <span class="kicker">
                <img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">Tiêu biểu<img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">
            </span>
            <h2>Di tích nổi bật</h2>
            <p>Những địa danh in đậm dấu ấn trong tiến trình lịch sử, được nhiều người tìm đến chiêm bái và tìm hiểu.</p>
            <div class="band-zigzag"></div>
        </div>
        <?php if ($featured): ?>
            <div class="row g-4">
                <?php foreach ($featured as $s): ?>
                    <div class="col-md-6 col-lg-4"><?php include TEMPLATES . '/site_card.php'; ?></div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-5">
                <a href="<?= base_url('di-tich') ?>" class="btn btn-bronze btn-lg">Xem tất cả di tích <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        <?php else: ?>
            <div class="empty-state"><img src="<?= base_url('assets/img/chua-mot-cot.svg') ?>" alt="">
                <p>Chưa có di tích nổi bật nào.</p></div>
        <?php endif; ?>
    </div>
</section>

<!-- ============ BẢNG XẾP HẠNG ============ -->
<section class="section section-alt" id="xep-hang">
    <div class="container">
        <div class="section-title reveal">
            <span class="kicker">
                <img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">Bảng xếp hạng<img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">
            </span>
            <h2>Di tích được yêu thích nhất</h2>
            <p>Xếp hạng theo điểm đánh giá của người dùng và số lượt xem trên trang.</p>
            <div class="band-zigzag"></div>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="rank-board reveal">
                    <h3><i class="bi bi-star-fill"></i> Đánh giá tốt nhất</h3>
                    <?php if ($topRated): ?>
                        <ol class="rank-list">
                            <?php foreach ($topRated as $i => $s): ?>
                                <li class="<?= $i === 0 ? 'first' : '' ?>">
                                    <span class="no"><?= $i + 1 ?></span>
                                    <a class="name" href="<?= site_url($s) ?>"><?= e($s['name']) ?><small><?= e($s['province_name']) ?></small></a>
                                    <span class="val"><?= stars((float)$s['avg_rating']) ?>
                                        <b><?= number_format((float)$s['avg_rating'], 1, ',', '') ?>/5</b>
                                        <small><?= (int)$s['rating_count'] ?> lượt đánh giá</small></span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <p class="text-secondary">Chưa có di tích nào được đánh giá.</p>
                    <?php endif; ?>
                    <a class="more" href="<?= url('di-tich', ['sap-xep' => 'danh-gia']) ?>">Xem toàn bộ xếp hạng <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="rank-board reveal">
                    <h3><i class="bi bi-eye-fill"></i> Được xem nhiều nhất</h3>
                    <?php if ($topViewed): ?>
                        <ol class="rank-list">
                            <?php foreach ($topViewed as $i => $s): ?>
                                <li class="<?= $i === 0 ? 'first' : '' ?>">
                                    <span class="no"><?= $i + 1 ?></span>
                                    <a class="name" href="<?= site_url($s) ?>"><?= e($s['name']) ?><small><?= e($s['province_name']) ?></small></a>
                                    <span class="val"><b><?= number_format((int)$s['views'], 0, ',', '.') ?></b>
                                        <small>lượt xem</small></span>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php else: ?>
                        <p class="text-secondary">Chưa có lượt xem nào.</p>
                    <?php endif; ?>
                    <a class="more" href="<?= url('di-tich', ['sap-xep' => 'xem-nhieu']) ?>">Xem toàn bộ xếp hạng <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============ LOẠI HÌNH ============ -->
<section class="section">
    <div class="container">
        <div class="section-title reveal">
            <span class="kicker">
                <img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">Phân loại<img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">
            </span>
            <h2>Các loại hình di tích</h2>
            <p>Từ chiến trường xưa đến chốn cung đình, từ di chỉ khảo cổ đến thắng cảnh non nước.</p>
            <div class="band-zigzag"></div>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach ($types as $t): ?>
                <div class="col-sm-6 col-lg-4 col-xl">
                    <a class="type-tile reveal" href="<?= url('di-tich', ['loai' => $t['id']]) ?>">
                        <span class="art"><img src="<?= type_art($t['name']) ?>" alt=""></span>
                        <h4><?= e($t['name']) ?></h4>
                        <p><?= e($t['description']) ?></p>
                        <span class="count"><?= (int)$t['total'] ?> di tích</span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ 34 TỈNH THÀNH ============ -->
<section class="section section-alt">
    <div class="container">
        <div class="section-title reveal">
            <span class="kicker">
                <img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">Non sông gấm vóc<img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">
            </span>
            <h2>Di tích khắp <?= count($provinces) ?> tỉnh thành</h2>
            <p>Theo sắp xếp đơn vị hành chính mới từ 01/7/2025: 6 thành phố trực thuộc Trung ương và 28 tỉnh.
               Ô sáng màu là nơi đã có di tích trên trang.</p>
            <div class="band-zigzag"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($byRegion as $region => $list): ?>
                <div class="col-lg-4">
                    <div class="region-col reveal">
                        <h3><?= e($region) ?> <small><?= count($list) ?> tỉnh thành</small></h3>
                        <div class="chips">
                            <?php foreach ($list as $p): ?>
                                <a class="chip <?= $p['total'] ? 'on' : '' ?>" href="<?= url('di-tich', ['tinh' => $p['id']]) ?>"
                                   title="<?= e($p['kind'] . ' ' . $p['name'] . ($p['merged_from'] ? ' – hợp nhất từ ' . $p['merged_from'] : '')) ?>">
                                    <?= e($p['name']) ?><?php if ($p['total']): ?><b><?= $p['total'] ?></b><?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= base_url('tinh-thanh') ?>" class="btn btn-outline-bronze">Xem chi tiết 34 tỉnh thành <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>

<!-- ============ TRÍCH DẪN ============ -->
<section class="quote-band">
    <div class="container">
        <blockquote>“Dân ta phải biết sử ta,<br>Cho tường gốc tích nước nhà Việt Nam.”</blockquote>
        <cite>Chủ tịch Hồ Chí Minh</cite>
    </div>
</section>

<!-- ============ DÒNG LỊCH SỬ ============ -->
<section class="section" id="dong-lich-su">
    <div class="container">
        <div class="section-title reveal">
            <span class="kicker">
                <img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">Dòng chảy thời gian<img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">
            </span>
            <h2>Những mốc son lịch sử</h2>
            <p>Đi qua những dấu mốc quan trọng trên chặng đường dựng nước và giữ nước của dân tộc.</p>
            <div class="band-zigzag"></div>
        </div>
        <div class="timeline">
            <?php foreach ($timeline as [$year, $title, $text]): ?>
                <div class="tl-item reveal">
                    <span class="dot"></span>
                    <div class="tl-card">
                        <div class="year"><?= e($year) ?></div>
                        <h4><?= e($title) ?></h4>
                        <p><?= e($text) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ MỚI CẬP NHẬT ============ -->
<?php if ($latest): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-title reveal">
            <span class="kicker">
                <img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">Mới cập nhật<img src="<?= base_url('assets/img/mai-dinh.svg') ?>" alt="">
            </span>
            <h2>Di tích mới thêm</h2>
            <div class="band-zigzag"></div>
        </div>
        <div class="row g-4">
            <?php foreach ($latest as $s): ?>
                <div class="col-md-6 col-xl-3"><?php include TEMPLATES . '/site_card.php'; ?></div>
            <?php endforeach; ?>
        </div>
        <?php if (!is_logged_in()): ?>
            <div class="panel text-center mt-5 reveal">
                <h3 class="mb-2">Lưu lại hành trình của riêng bạn</h3>
                <p class="text-secondary mb-3">Tạo tài khoản để đánh dấu di tích yêu thích và chia sẻ cảm nhận sau mỗi chuyến đi.</p>
                <a href="<?= base_url('dang-ky') ?>" class="btn btn-bronze">Tạo tài khoản miễn phí</a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<?php require TEMPLATES . '/footer.php'; ?>
