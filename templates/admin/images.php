<a href="<?= e(url('admin/sites.php')) ?>">&laquo; Danh sách di tích</a>
<h1 class="h3 my-3">Bộ sưu tập ảnh: <?= e($site['name']) ?></h1>

<form class="card card-body mb-4" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <label class="form-label" for="images">Chọn ảnh (tối đa <?= e($maxFiles) ?> ảnh, mỗi ảnh JPG/PNG/WEBP ≤ <?= e(config('upload_max_bytes') / 1024 / 1024) ?>MB)</label>
    <div class="d-flex flex-wrap gap-2">
        <input class="form-control w-auto flex-grow-1" id="images" type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required>
        <button class="btn btn-heritage" type="submit">Tải lên</button>
    </div>
</form>

<?php if (!$images): ?>
    <div class="alert alert-info">Chưa có ảnh bổ sung. Ảnh đại diện được quản lý trong trang sửa di tích.</div>
<?php else: ?>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        <?php foreach ($images as $image): ?>
            <div class="col">
                <div class="card h-100">
                    <img class="card-img-top" style="height: 140px; object-fit: cover" src="<?= e(image_url($image['filename'])) ?>" alt="Ảnh <?= e($image['id']) ?>">
                    <div class="card-body p-2 text-center">
                        <form method="post" data-confirm="Xóa ảnh này?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="image_id" value="<?= e($image['id']) ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
