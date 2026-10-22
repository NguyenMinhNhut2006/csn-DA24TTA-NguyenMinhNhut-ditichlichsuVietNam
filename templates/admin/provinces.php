<h1 class="h3 mb-3">Quản lý địa phương</h1>
<div class="row g-4">
    <div class="col-lg-4">
        <form class="card card-body" method="post" action="<?= e(url('admin/provinces.php' . ($editing ? '?edit=' . $editing['id'] : ''))) ?>" novalidate>
            <h2 class="h5"><?= $editing ? 'Sửa địa phương' : 'Thêm địa phương' ?></h2>
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
            <label class="form-label" for="name">Tên tỉnh/thành phố *</label>
            <input class="form-control<?= $error ? ' is-invalid' : '' ?>" id="name" name="name" maxlength="100" required value="<?= e($name) ?>">
            <?php if ($error): ?><div class="invalid-feedback"><?= e($error) ?></div><?php endif; ?>
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-heritage" type="submit">Lưu</button>
                <?php if ($editing): ?>
                    <a class="btn btn-outline-secondary" href="<?= e(url('admin/provinces.php')) ?>">Hủy</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="table-responsive">
            <table class="table table-hover align-middle bg-white">
                <thead><tr><th>Tên</th><th>Số di tích</th><th class="text-end">Thao tác</th></tr></thead>
                <tbody>
                <?php foreach ($provinces as $province): ?>
                    <tr>
                        <td><?= e($province['name']) ?></td>
                        <td><?= e($province['site_count']) ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/provinces.php?edit=' . $province['id'])) ?>">Sửa</a>
                            <form class="d-inline" method="post" data-confirm="Xóa địa phương &quot;<?= e($province['name']) ?>&quot;?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e($province['id']) ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
