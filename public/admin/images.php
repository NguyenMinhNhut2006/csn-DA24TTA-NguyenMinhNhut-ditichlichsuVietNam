<?php
// Bộ sưu tập ảnh của 1 di tích: tải lên nhiều ảnh, xóa từng ảnh.
require __DIR__ . '/../../src/bootstrap.php';
require_admin();

const MAX_FILES_PER_UPLOAD = 10;

$site = site_find(input_int($_GET, 'site_id'));
if ($site === null) {
    not_found();
}
$backUrl = 'admin/images.php?site_id=' . $site['id'];

if (is_post()) {
    csrf_verify();

    if (input_str($_POST, 'action') === 'delete') {
        $image = image_find(input_int($_POST, 'image_id'));
        // Chỉ xóa ảnh thuộc đúng di tích đang xem.
        if ($image !== null && $image['site_id'] === $site['id']) {
            image_delete($image['id']);
            delete_upload($image['filename']);
            flash('success', 'Đã xóa ảnh.');
        }
        redirect($backUrl);
    }

    $files = uploaded_files('images');
    $errors = array_filter(array_map('image_upload_error', $files));
    if (!$files) {
        $errors[] = 'Vui lòng chọn ít nhất 1 ảnh.';
    } elseif (count($files) > MAX_FILES_PER_UPLOAD) {
        $errors[] = 'Mỗi lần chỉ tải tối đa ' . MAX_FILES_PER_UPLOAD . ' ảnh.';
    }

    // Có bất kỳ file lỗi => không lưu file nào, để người dùng chọn lại.
    if ($errors) {
        foreach ($errors as $error) {
            flash('danger', $error);
        }
    } else {
        foreach ($files as $file) {
            image_create($site['id'], save_image_upload($file));
        }
        flash('success', 'Đã tải lên ' . count($files) . ' ảnh.');
    }
    redirect($backUrl);
}

render('admin/images', [
    'pageTitle' => 'Ảnh: ' . $site['name'],
    'site' => $site,
    'images' => image_list($site['id']),
    'maxFiles' => MAX_FILES_PER_UPLOAD,
], 'admin');
