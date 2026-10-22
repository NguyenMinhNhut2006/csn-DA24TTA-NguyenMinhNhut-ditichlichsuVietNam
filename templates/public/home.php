<section class="hero text-white">
    <div class="container py-5">
        <h1 class="display-5 fw-bold">Khám phá di tích lịch sử và văn hóa Việt Nam</h1>
        <p class="lead col-lg-8">Tra cứu thông tin về các di tích, danh lam thắng cảnh tiêu biểu trên khắp các tỉnh, thành phố.</p>
        <form class="row g-2 col-lg-8" action="<?= e(url('sites.php')) ?>" method="get" role="search">
            <div class="col-sm-9">
                <label class="visually-hidden" for="hero-q">Tên di tích</label>
                <input class="form-control form-control-lg" id="hero-q" type="search" name="q" placeholder="Nhập tên di tích...">
            </div>
            <div class="col-sm-3 d-grid">
                <button class="btn btn-warning btn-lg" type="submit">Tìm kiếm</button>
            </div>
        </form>
    </div>
</section>

<div class="container">
    <section class="mt-5">
        <h2 class="section-title">Di tích nổi bật</h2>
        <?php if (!$featured): ?>
            <p class="text-muted">Chưa có di tích nổi bật.</p>
        <?php endif; ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($featured as $site) require TEMPLATE_DIR . '/public/_site_card.php'; ?>
        </div>
    </section>

    <section class="mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="section-title">Mới cập nhật</h2>
            <a href="<?= e(url('sites.php')) ?>">Xem tất cả &raquo;</a>
        </div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($latest as $site) require TEMPLATE_DIR . '/public/_site_card.php'; ?>
        </div>
    </section>

    <section class="mt-5" id="loai-di-tich">
        <h2 class="section-title">Loại di tích</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
            <?php foreach ($types as $type): ?>
                <div class="col">
                    <a class="card h-100 text-decoration-none text-dark category-card" href="<?= e(url('sites.php?type_id=' . $type['id'])) ?>">
                        <div class="card-body">
                            <h3 class="h6 fw-bold"><?= e($type['name']) ?></h3>
                            <p class="small text-muted mb-1"><?= e($type['description']) ?></p>
                            <span class="badge bg-secondary"><?= e($type['site_count']) ?> di tích</span>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="mt-5" id="dia-phuong">
        <h2 class="section-title">Khu vực địa phương</h2>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($provinces as $province): ?>
                <?php if ($province['site_count'] > 0): ?>
                    <a class="btn btn-outline-heritage" href="<?= e(url('sites.php?province_id=' . $province['id'])) ?>">
                        <?= e($province['name']) ?> <span class="badge bg-heritage"><?= e($province['site_count']) ?></span>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>
</div>
