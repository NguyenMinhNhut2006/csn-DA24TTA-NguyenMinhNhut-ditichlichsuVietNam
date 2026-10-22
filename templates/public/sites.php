<div class="container mt-4">
    <h1 class="h2 mb-3"><?= e($pageTitle) ?></h1>

    <form class="card card-body mb-4" method="get" action="<?= e(url('sites.php')) ?>" role="search">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label" for="q">Tên di tích</label>
                <!-- value giữ lại điều kiện tìm kiếm sau khi gửi form -->
                <input class="form-control" type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Ví dụ: Hội An">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="province_id">Tỉnh/thành phố</label>
                <select class="form-select" id="province_id" name="province_id">
                    <option value="">Tất cả</option>
                    <?php foreach ($provinces as $province): ?>
                        <option value="<?= e($province['id']) ?>" <?= $province['id'] === $filters['province_id'] ? 'selected' : '' ?>><?= e($province['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" for="type_id">Loại di tích</label>
                <select class="form-select" id="type_id" name="type_id">
                    <option value="">Tất cả</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= e($type['id']) ?>" <?= $type['id'] === $filters['type_id'] ? 'selected' : '' ?>><?= e($type['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-grid gap-1">
                <button class="btn btn-heritage" type="submit">Lọc</button>
                <a class="btn btn-link btn-sm" href="<?= e(url('sites.php')) ?>">Xóa bộ lọc</a>
            </div>
        </div>
    </form>

    <?php if ($total === 0): ?>
        <div class="alert alert-info">Không tìm thấy di tích nào phù hợp với điều kiện tìm kiếm.</div>
    <?php else: ?>
        <p class="text-muted">Tìm thấy <?= e($total) ?> di tích.</p>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($sites as $site) require TEMPLATE_DIR . '/public/_site_card.php'; ?>
        </div>
        <?php require TEMPLATE_DIR . '/partials/pagination.php'; ?>
    <?php endif; ?>
</div>
