<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Quản lý di tích (<?= e($total) ?>)</h1>
    <a class="btn btn-heritage" href="<?= e(url('admin/site_edit.php')) ?>">+ Thêm di tích</a>
</div>

<form class="row g-2 mb-3" method="get" role="search">
    <div class="col-sm-8 col-md-5">
        <label class="visually-hidden" for="q">Tên di tích</label>
        <input class="form-control" type="search" id="q" name="q" value="<?= e($filters['q']) ?>" placeholder="Tìm theo tên...">
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary" type="submit">Tìm</button></div>
</form>

<?php if (!$sites): ?>
    <div class="alert alert-info">Không có di tích nào.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white">
            <thead>
            <tr><th>Ảnh</th><th>Tên di tích</th><th>Tỉnh/thành</th><th>Loại</th><th>Nổi bật</th><th class="text-end">Thao tác</th></tr>
            </thead>
            <tbody>
            <?php foreach ($sites as $site): ?>
                <tr>
                    <td><img class="admin-thumb rounded" src="<?= e(image_url($site['thumbnail'])) ?>" alt=""></td>
                    <td><?= e($site['name']) ?></td>
                    <td><?= e($site['province_name']) ?></td>
                    <td><?= e($site['type_name']) ?></td>
                    <td><?= $site['is_featured'] ? '<span class="badge bg-warning text-dark">Có</span>' : '' ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= e(url('site.php?id=' . $site['id'])) ?>" target="_blank">Xem</a>
                        <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/site_edit.php?id=' . $site['id'])) ?>">Sửa</a>
                        <a class="btn btn-sm btn-outline-success" href="<?= e(url('admin/images.php?site_id=' . $site['id'])) ?>">Ảnh</a>
                        <form class="d-inline" method="post" action="<?= e(url('admin/site_delete.php')) ?>"
                              data-confirm="Xóa di tích &quot;<?= e($site['name']) ?>&quot; và toàn bộ ảnh của nó?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= e($site['id']) ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php require TEMPLATE_DIR . '/partials/pagination.php'; ?>
<?php endif; ?>
