<?php
require_once __DIR__ . '/../src/bootstrap.php';

$stats = $pdo->query('SELECT (SELECT COUNT(*) FROM heritage_sites) sites, (SELECT COUNT(*) FROM provinces) provinces,
                             (SELECT COUNT(*) FROM heritage_types) types, (SELECT COUNT(*) FROM users WHERE role = "user") users')->fetch();
$info = SITE_INFO;

$pageTitle = 'Giới thiệu';
$activeNav = 'about';
require TEMPLATES . '/header.php';
?>
<section class="page-head">
    <img class="arch-bg" src="<?= base_url('assets/img/khue-van-cac.svg') ?>" alt="">
    <div class="container">
        <div class="crumbs"><a href="<?= base_url() ?>">Trang chủ</a> <span>/ Giới thiệu</span></div>
        <h1>Về <?= e($info['ten_web']) ?></h1>
        <p><?= e($info['loai']) ?> · <?= e($info['de_tai']) ?></p>
    </div>
</section>

<section class="section pt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <article class="article h-100">
                    <h2>Mục đích của trang web</h2>
                    <p>“Dân ta phải biết sử ta, cho tường gốc tích nước nhà Việt Nam.” Trang web được xây dựng để giúp người Việt, nhất là các bạn trẻ, dễ dàng tìm hiểu về những di tích lịch sử, công trình kiến trúc và danh lam thắng cảnh gắn với tiến trình dựng nước và giữ nước của dân tộc.</p>
                    <h2>Trang web có gì?</h2>
                    <ul class="feature-list">
                        <li><i class="bi bi-search"></i>Tra cứu di tích theo tên, loại hình và <a href="<?= base_url('tinh-thanh') ?>">34 tỉnh thành</a> theo sắp xếp hành chính mới.</li>
                        <li><i class="bi bi-book"></i>Đọc lịch sử hình thành, giá trị, kiến trúc và thông tin tham quan của từng di tích.</li>
                        <li><i class="bi bi-geo-alt"></i>Xem vị trí di tích trên bản đồ và chỉ đường tới nơi.</li>
                        <li><i class="bi bi-heart"></i>Tạo tài khoản để lưu di tích yêu thích, chấm sao và chia sẻ cảm nhận.</li>
                        <li><i class="bi bi-shield-lock"></i>Khu quản trị để cập nhật di tích, tỉnh thành, người dùng và kiểm duyệt bình luận.</li>
                    </ul>
                    <h2>Công nghệ sử dụng</h2>
                    <p>PHP 8, cơ sở dữ liệu MySQL (MariaDB trên XAMPP), Bootstrap 5 và bộ hình minh họa kiến trúc Việt (Khuê Văn Các, Chùa Một Cột, Ngọ Môn, mái đình, Cột cờ Hà Nội, trống đồng và chim Lạc Đông Sơn) được vẽ riêng bằng SVG.</p>
                </article>
            </div>
            <div class="col-lg-5">
                <div class="info-card mb-4">
                    <div class="head"><i class="bi bi-person-badge me-2"></i>Người thực hiện</div>
                    <ul>
                        <?php if ($info['ho_ten'] !== ''): ?>
                            <li><i class="bi bi-person"></i><div><small>Họ và tên</small><?= e($info['ho_ten']) ?></div></li>
                        <?php endif; ?>
                        <li><i class="bi bi-mortarboard"></i><div><small>Chức vụ</small><?= e($info['chuc_vu']) ?></div></li>
                        <li><i class="bi bi-building"></i><div><small>Đơn vị</small><?= e($info['don_vi']) ?></div></li>
                        <li><i class="bi bi-chat-dots"></i><div><small>Zalo</small><a href="<?= e(zalo_link()) ?>" target="_blank" rel="noopener"><?= e($info['zalo']) ?></a></div></li>
                        <li><i class="bi bi-envelope"></i><div><small>Gmail</small><a href="mailto:<?= e($info['email']) ?>"><?= e($info['email']) ?></a></div></li>
                    </ul>
                    <div class="px-3 pb-3 d-flex gap-2">
                        <a class="btn btn-bronze flex-fill" href="<?= e(zalo_link()) ?>" target="_blank" rel="noopener"><i class="bi bi-chat-dots me-1"></i>Nhắn Zalo</a>
                        <a class="btn btn-outline-bronze flex-fill" href="mailto:<?= e($info['email']) ?>"><i class="bi bi-envelope me-1"></i>Gửi email</a>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6"><div class="mini-stat"><b><?= (int)$stats['sites'] ?></b><span>Di tích</span></div></div>
                    <div class="col-6"><div class="mini-stat"><b><?= (int)$stats['provinces'] ?></b><span>Tỉnh thành</span></div></div>
                    <div class="col-6"><div class="mini-stat"><b><?= (int)$stats['types'] ?></b><span>Loại hình</span></div></div>
                    <div class="col-6"><div class="mini-stat"><b><?= (int)$stats['users'] ?></b><span>Thành viên</span></div></div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php require TEMPLATES . '/footer.php'; ?>
