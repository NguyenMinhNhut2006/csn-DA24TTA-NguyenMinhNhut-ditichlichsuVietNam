<?php
/** Biểu mẫu di tích. Biến dùng: $site (null khi thêm mới), $images, $errors, $provinces, $types */
$v = fn(string $k) => e($_POST[$k] ?? ($site[$k] ?? ''));
$sel = fn(string $k, $id) => (int)($_POST[$k] ?? ($site[$k] ?? 0)) === (int)$id ? 'selected' : '';
$featured = $_SERVER['REQUEST_METHOD'] === 'POST' ? isset($_POST['is_featured']) : !empty($site['is_featured']);
?>
<?php if ($errors): ?>
    <div class="alert alert-danger"><ul class="mb-0 ps-3"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="box">
                <div class="box-body">
                    <div class="form-section mt-0">Thông tin chung</div>
                    <div class="mb-3">
                        <label class="form-label">Tên di tích <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-lg" value="<?= $v('name') ?>" required maxlength="255">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Tỉnh / Thành phố <span class="text-danger">*</span></label>
                            <select name="province_id" class="form-select" required>
                                <option value="">— Chọn tỉnh —</option>
                                <?= province_options($pdo, (int)($_POST['province_id'] ?? ($site['province_id'] ?? 0))) ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Loại di tích <span class="text-danger">*</span></label>
                            <select name="type_id" class="form-select" required>
                                <option value="">— Chọn loại —</option>
                                <?php foreach ($types as $t): ?>
                                    <option value="<?= $t['id'] ?>" <?= $sel('type_id', $t['id']) ?>><?= e($t['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Địa chỉ cụ thể <span class="text-danger">*</span></label>
                        <input type="text" name="address" class="form-control" value="<?= $v('address') ?>" required maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tóm tắt ngắn <span class="text-danger">*</span> <small class="text-secondary fw-normal">(hiển thị trên thẻ di tích, tối đa 500 ký tự)</small></label>
                        <textarea name="summary" class="form-control" rows="2" maxlength="500" required><?= $v('summary') ?></textarea>
                    </div>

                    <div class="form-section">Nội dung chi tiết</div>
                    <div class="mb-3">
                        <label class="form-label">Lịch sử hình thành</label>
                        <textarea name="history" class="form-control" rows="5"><?= $v('history') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giá trị và ý nghĩa</label>
                        <textarea name="significance" class="form-control" rows="4"><?= $v('significance') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kiến trúc, cảnh quan</label>
                        <textarea name="description" class="form-control" rows="5"><?= $v('description') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Thông tin tham quan <small class="text-secondary fw-normal">(giờ mở cửa, giá vé, lưu ý…)</small></label>
                        <textarea name="visit_info" class="form-control" rows="3"><?= $v('visit_info') ?></textarea>
                    </div>

                    <div class="form-section">Vị trí và nguồn</div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Vĩ độ</label>
                            <input type="text" name="latitude" class="form-control" value="<?= $v('latitude') ?>" placeholder="21.0285">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kinh độ</label>
                            <input type="text" name="longitude" class="form-control" value="<?= $v('longitude') ?>" placeholder="105.8355">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nguồn tham khảo (đường dẫn)</label>
                            <input type="url" name="source_url" class="form-control" value="<?= $v('source_url') ?>" placeholder="https://…">
                        </div>
                        <div class="col-12">
                            <small class="text-secondary"><i class="bi bi-lightbulb me-1"></i>Mẹo: mở Google Maps, nhấp chuột phải vào vị trí di tích để sao chép tọa độ. Có tọa độ thì trang chi tiết sẽ hiện bản đồ.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="box mb-4">
                <div class="box-head"><h2>Xuất bản</h2></div>
                <div class="box-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_featured" id="feat" value="1" <?= $featured ? 'checked' : '' ?>>
                        <label class="form-check-label" for="feat">Đánh dấu là <b>di tích nổi bật</b></label>
                    </div>
                    <?php if ($site): ?>
                        <p class="small text-secondary mb-3">
                            Tạo lúc <?= date('d/m/Y H:i', strtotime($site['created_at'])) ?><br>
                            Cập nhật <?= date('d/m/Y H:i', strtotime($site['updated_at'])) ?><br>
                            <?= number_format((int)$site['views'], 0, ',', '.') ?> lượt xem
                        </p>
                    <?php endif; ?>
                    <button class="btn btn-bronze w-100"><i class="bi bi-check2-circle me-1"></i><?= $site ? 'Lưu thay đổi' : 'Thêm di tích' ?></button>
                    <?php if ($site): ?>
                        <a class="btn btn-outline-bronze w-100 mt-2" href="<?= site_url($site) ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-1"></i>Xem trên trang web</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="box mb-4">
                <div class="box-head"><h2>Ảnh đại diện</h2></div>
                <div class="box-body">
                    <div class="preview-main" id="thumbPreview"><?= site_cover($site ?? ['name' => 'Di tích mới', 'type_id' => 0]) ?></div>
                    <div class="upload-zone">
                        <input type="file" name="thumbnail" accept="image/*" data-preview="#thumbPreview">
                        <i class="bi bi-image"></i>
                        <div class="small">Bấm để chọn ảnh<br><span class="text-secondary">JPG, PNG, WEBP · tối đa 5MB</span></div>
                    </div>
                    <?php if (!empty($site['thumbnail'])): ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_thumbnail" id="rmThumb" value="1">
                            <label class="form-check-label small" for="rmThumb">Gỡ ảnh đại diện hiện tại</label>
                        </div>
                    <?php endif; ?>
                    <label class="form-label small mt-3 mb-1">Tác giả / nguồn ảnh</label>
                    <input type="text" name="thumbnail_credit" class="form-control form-control-sm mb-2" maxlength="255" value="<?= $v('thumbnail_credit') ?>" placeholder="VD: Ảnh: Nguyễn Văn A · CC BY-SA 4.0">
                    <input type="url" name="thumbnail_credit_url" class="form-control form-control-sm" value="<?= $v('thumbnail_credit_url') ?>" placeholder="Đường dẫn trang gốc của ảnh">
                    <small class="text-secondary d-block mt-1">Ảnh lấy từ nơi khác cần ghi rõ tác giả và giấy phép.</small>
                </div>
            </div>

            <div class="box">
                <div class="box-head"><h2>Thư viện ảnh</h2></div>
                <div class="box-body">
                    <?php if ($images): ?>
                        <p class="small text-secondary mb-2">Tích chọn ảnh muốn xóa rồi bấm lưu.</p>
                        <div class="gallery-admin mb-3">
                            <?php foreach ($images as $img): ?>
                                <label title="Chọn để xóa">
                                    <input type="checkbox" class="form-check-input" name="remove_images[]" value="<?= $img['id'] ?>">
                                    <img src="<?= e(base_url('uploads/' . $img['filename'])) ?>" alt="">
                                </label>
                            <?php endforeach; ?>
                        </div>
                        <details class="mb-3">
                            <summary class="small fw-semibold">Chú thích và nguồn của từng ảnh</summary>
                            <?php foreach ($images as $i => $img): ?>
                                <div class="d-flex gap-2 align-items-start mt-2">
                                    <img src="<?= e(base_url('uploads/' . $img['filename'])) ?>" alt="" style="width:56px;height:42px;object-fit:cover;border-radius:6px;flex:none">
                                    <div class="flex-grow-1">
                                        <input type="text" name="img_caption[<?= $img['id'] ?>]" class="form-control form-control-sm mb-1" maxlength="255" value="<?= e($img['caption'] ?? '') ?>" placeholder="Chú thích ảnh <?= $i + 1 ?>">
                                        <input type="text" name="img_credit[<?= $img['id'] ?>]" class="form-control form-control-sm" maxlength="255" value="<?= e($img['credit'] ?? '') ?>" placeholder="Tác giả / giấy phép">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </details>
                    <?php endif; ?>
                    <div class="upload-zone">
                        <input type="file" name="gallery[]" accept="image/*" multiple data-count-label="#galleryCount">
                        <i class="bi bi-images"></i>
                        <div class="small">Thêm nhiều ảnh cùng lúc</div>
                        <div class="small fw-semibold text-danger" id="galleryCount"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
