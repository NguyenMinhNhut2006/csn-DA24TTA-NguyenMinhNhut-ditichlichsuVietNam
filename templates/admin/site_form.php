<?php
/** In class lỗi + thông báo lỗi của 1 trường. */
$invalid = fn (string $field) => isset($errors[$field]) ? ' is-invalid' : '';
$feedback = fn (string $field) => isset($errors[$field]) ? '<div class="invalid-feedback">' . e($errors[$field]) . '</div>' : '';
$textareas = [
    'history' => 'Lịch sử hình thành',
    'significance' => 'Giá trị lịch sử, văn hóa',
    'description' => 'Mô tả chi tiết',
    'visit_info' => 'Thông tin tham quan',
];
?>
<h1 class="h3 mb-3"><?= e($pageTitle) ?></h1>
<?php if ($errors): ?>
    <div class="alert alert-danger">Vui lòng kiểm tra lại các trường được đánh dấu.</div>
<?php endif; ?>

<form class="card card-body" method="post" enctype="multipart/form-data" novalidate>
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label" for="name">Tên di tích *</label>
            <input class="form-control<?= $invalid('name') ?>" id="name" name="name" maxlength="255" required value="<?= e($form['name'] ?? '') ?>">
            <?= $feedback('name') ?>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" value="1" <?= !empty($form['is_featured']) ? 'checked' : '' ?>>
                <label class="form-check-label" for="is_featured">Hiển thị ở mục nổi bật</label>
            </div>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="province_id">Tỉnh/thành phố *</label>
            <select class="form-select<?= $invalid('province_id') ?>" id="province_id" name="province_id" required>
                <option value="">-- Chọn --</option>
                <?php foreach ($provinces as $province): ?>
                    <option value="<?= e($province['id']) ?>" <?= $province['id'] === (int) $form['province_id'] ? 'selected' : '' ?>><?= e($province['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $feedback('province_id') ?>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="type_id">Loại di tích *</label>
            <select class="form-select<?= $invalid('type_id') ?>" id="type_id" name="type_id" required>
                <option value="">-- Chọn --</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?= e($type['id']) ?>" <?= $type['id'] === (int) $form['type_id'] ? 'selected' : '' ?>><?= e($type['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?= $feedback('type_id') ?>
        </div>

        <div class="col-12">
            <label class="form-label" for="address">Địa chỉ *</label>
            <input class="form-control<?= $invalid('address') ?>" id="address" name="address" maxlength="255" required value="<?= e($form['address'] ?? '') ?>">
            <?= $feedback('address') ?>
        </div>
        <div class="col-12">
            <label class="form-label" for="summary">Mô tả ngắn * <small class="text-muted">(tối đa 500 ký tự, hiển thị trên thẻ di tích)</small></label>
            <textarea class="form-control<?= $invalid('summary') ?>" id="summary" name="summary" rows="2" maxlength="500" required><?= e($form['summary'] ?? '') ?></textarea>
            <?= $feedback('summary') ?>
        </div>

        <?php foreach ($textareas as $field => $label): ?>
            <div class="col-12">
                <label class="form-label" for="<?= $field ?>"><?= e($label) ?></label>
                <textarea class="form-control<?= $invalid($field) ?>" id="<?= $field ?>" name="<?= $field ?>" rows="4"><?= e($form[$field] ?? '') ?></textarea>
                <?= $feedback($field) ?>
            </div>
        <?php endforeach; ?>

        <div class="col-md-3">
            <label class="form-label" for="latitude">Vĩ độ</label>
            <input class="form-control<?= $invalid('latitude') ?>" id="latitude" name="latitude" inputmode="decimal" placeholder="16.469800" value="<?= e($form['latitude'] ?? '') ?>">
            <?= $feedback('latitude') ?>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="longitude">Kinh độ</label>
            <input class="form-control" id="longitude" name="longitude" inputmode="decimal" placeholder="107.578600" value="<?= e($form['longitude'] ?? '') ?>">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="source_url">Nguồn tham khảo (URL)</label>
            <input class="form-control<?= $invalid('source_url') ?>" id="source_url" name="source_url" type="url" maxlength="500" value="<?= e($form['source_url'] ?? '') ?>">
            <?= $feedback('source_url') ?>
        </div>

        <div class="col-md-6">
            <label class="form-label" for="thumbnail">Ảnh đại diện <small class="text-muted">(JPG, PNG, WEBP, tối đa <?= e(config('upload_max_bytes') / 1024 / 1024) ?>MB)</small></label>
            <input class="form-control<?= $invalid('thumbnail') ?>" id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp">
            <?= $feedback('thumbnail') ?>
            <?php if (!empty($site['thumbnail'])): ?>
                <img class="mt-2 rounded" style="max-height: 120px" src="<?= e(image_url($site['thumbnail'])) ?>" alt="Ảnh đại diện hiện tại">
                <div class="form-text">Chọn ảnh mới nếu muốn thay ảnh hiện tại.</div>
            <?php endif; ?>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-heritage" type="submit">Lưu</button>
        <a class="btn btn-outline-secondary" href="<?= e(url('admin/sites.php')) ?>">Hủy</a>
        <?php if ($site): ?>
            <a class="btn btn-outline-success ms-auto" href="<?= e(url('admin/images.php?site_id=' . $site['id'])) ?>">Quản lý bộ sưu tập ảnh</a>
        <?php endif; ?>
    </div>
</form>
