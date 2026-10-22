<h1 class="h3 mb-3">Quản lý loại di tích</h1>
<div class="row g-4">
    <div class="col-lg-4">
        <form class="card card-body" method="post" action="<?= e(url('admin/types.php' . ($editing ? '?edit=' . $editing['id'] : ''))) ?>" novalidate>
            <h2 class="h5"><?= $editing ? 'Sửa loại di tích' : 'Thêm loại di tích' ?></h2>
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= e($editing['id'] ?? '') ?>">
            <label class="form-label" for="name">Tên loại *</label>
            <input class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>" id="name" name="name" maxlength="100" required value="<?= e($name) ?>">
            <?php if (isset($errors['name'])): ?><div class="invalid-feedback"><?= e($errors['name']) ?></div><?php endif; ?>
            <label class="form-label mt-3" for="description">Mô tả</label>
            <textarea class="form-control<?= isset($errors['description']) ? ' is-invalid' : '' ?>" id="description" name="description" rows="3" maxlength="500"><?= e($description) ?></textarea>
            <?php if (isset($errors['description'])): ?><div class="invalid-feedback"><?= e($errors['description']) ?></div><?php endif; ?>
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-heritage" type="submit">Lưu</button>
                <?php if ($editing): ?>
                    <a class="btn btn-outline-secondary" href="<?= e(url('admin/types.php')) ?>">Hủy</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="table-responsive">
            <table class="table table-hover align-middle bg-white">
                <thead><tr><th>Tên</th><th>Mô tả</th><th>Số di tích</th><th class="text-end">Thao tác</th></tr></thead>
                <tbody>
                <?php foreach ($types as $type): ?>
                    <tr>
                        <td><?= e($type['name']) ?></td>
                        <td class="small text-muted"><?= e($type['description']) ?></td>
                        <td><?= e($type['site_count']) ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(url('admin/types.php?edit=' . $type['id'])) ?>">Sửa</a>
                            <form class="d-inline" method="post" data-confirm="Xóa loại &quot;<?= e($type['name']) ?>&quot;?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= e($type['id']) ?>">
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
