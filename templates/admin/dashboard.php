<h1 class="h3 mb-4">Tổng quan</h1>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <a class="card card-body text-decoration-none" href="<?= e(url('admin/sites.php')) ?>">
            <span class="text-muted">Di tích</span><span class="display-6"><?= e($siteCount) ?></span>
        </a>
    </div>
    <div class="col-sm-6 col-lg-3">
        <a class="card card-body text-decoration-none" href="<?= e(url('admin/provinces.php')) ?>">
            <span class="text-muted">Địa phương</span><span class="display-6"><?= e($provinceCount) ?></span>
        </a>
    </div>
    <div class="col-sm-6 col-lg-3">
        <a class="card card-body text-decoration-none" href="<?= e(url('admin/types.php')) ?>">
            <span class="text-muted">Loại di tích</span><span class="display-6"><?= e(count($types)) ?></span>
        </a>
    </div>
</div>
<h2 class="h5">Số di tích theo loại</h2>
<ul class="list-group col-lg-6">
    <?php foreach ($types as $type): ?>
        <li class="list-group-item d-flex justify-content-between">
            <?= e($type['name']) ?><span class="badge bg-secondary"><?= e($type['site_count']) ?></span>
        </li>
    <?php endforeach; ?>
</ul>
<a class="btn btn-heritage mt-4" href="<?= e(url('admin/site_edit.php')) ?>">+ Thêm di tích</a>
