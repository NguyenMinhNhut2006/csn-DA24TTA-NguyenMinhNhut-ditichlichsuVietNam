<?php
// Xóa di tích: chỉ nhận POST có CSRF token (không xóa qua link GET).
require __DIR__ . '/../../src/bootstrap.php';
require_admin();

if (!is_post()) {
    redirect('admin/sites.php');
}
csrf_verify();

$site = site_find(input_int($_POST, 'id'));
if ($site === null) {
    flash('warning', 'Di tích không tồn tại hoặc đã bị xóa.');
    redirect('admin/sites.php');
}

// Lấy danh sách file trước khi xóa; bản ghi ảnh tự xóa theo nhờ ON DELETE CASCADE.
$files = array_merge([$site['thumbnail']], array_column(image_list($site['id']), 'filename'));
site_delete($site['id']);
foreach ($files as $file) {
    delete_upload($file);
}

flash('success', 'Đã xóa di tích "' . $site['name'] . '".');
redirect('admin/sites.php');
