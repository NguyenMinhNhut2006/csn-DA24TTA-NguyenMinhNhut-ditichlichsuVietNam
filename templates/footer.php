</main>
<footer class="site-footer">
    <div class="footer-skyline"></div>
    <div class="container position-relative" style="z-index:1">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="brand mb-3" href="<?= base_url() ?>">
                    <img src="<?= base_url('assets/img/logo.svg') ?>" alt="">
                    <span><b>Di Sản Việt</b><small>Hồn thiêng sông núi</small></span>
                </a>
                <p class="mt-3 mb-0" style="max-width:420px">
                    Nơi lưu giữ và giới thiệu những di tích lịch sử, công trình kiến trúc và danh thắng
                    gắn với hơn bốn nghìn năm dựng nước và giữ nước của dân tộc Việt Nam.
                </p>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Khám phá</h5>
                <ul>
                    <li><a href="<?= base_url('di-tich') ?>">Tất cả di tích</a></li>
                    <li><a href="<?= url('di-tich', ['noi-bat' => 1]) ?>">Di tích nổi bật</a></li>
                    <li><a href="<?= base_url('tinh-thanh') ?>">34 tỉnh thành</a></li>
                    <li><a href="<?= base_url('#dong-lich-su') ?>">Dòng lịch sử</a></li>
                    <li><a href="<?= base_url('gioi-thieu') ?>">Giới thiệu</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h5>Tài khoản</h5>
                <ul>
                    <?php if (is_logged_in()): ?>
                        <li><a href="<?= base_url('tai-khoan') ?>">Trang cá nhân</a></li>
                        <li><a href="<?= url('tai-khoan', ['muc' => 'yeu-thich']) ?>">Di tích yêu thích</a></li>
                    <?php else: ?>
                        <li><a href="<?= base_url('dang-nhap') ?>">Đăng nhập</a></li>
                        <li><a href="<?= base_url('dang-ky') ?>">Tạo tài khoản</a></li>
                    <?php endif; ?>
                    <li><a href="<?= base_url('quan-tri/dang-nhap') ?>">Dành cho quản trị viên</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5>Người thực hiện</h5>
                <ul class="contact-list">
                    <?php if (SITE_INFO['ho_ten'] !== ''): ?>
                        <li><i class="bi bi-person"></i><?= e(SITE_INFO['ho_ten']) ?></li>
                    <?php endif; ?>
                    <li><i class="bi bi-mortarboard"></i><?= e(SITE_INFO['chuc_vu'] . ', ' . SITE_INFO['don_vi']) ?></li>
                    <li><i class="bi bi-chat-dots"></i>Zalo: <a href="<?= e(zalo_link()) ?>" target="_blank" rel="noopener"><?= e(SITE_INFO['zalo']) ?></a></li>
                    <li><i class="bi bi-envelope"></i><a href="mailto:<?= e(SITE_INFO['email']) ?>"><?= e(SITE_INFO['email']) ?></a></li>
                </ul>
            </div>
        </div>
        <div class="copy d-flex flex-wrap justify-content-between gap-2">
            <span>© <?= date('Y') ?> <?= e(SITE_INFO['ten_web']) ?> · <?= e(SITE_INFO['loai']) ?> · <?= e(SITE_INFO['don_vi']) ?></span>
            <span class="fst-italic">“Uống nước nhớ nguồn”</span>
        </div>
    </div>
</footer>

<div class="lightbox" id="lightbox"><figure><img src="" alt=""><figcaption></figcaption></figure></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/kiem-tra-form.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
