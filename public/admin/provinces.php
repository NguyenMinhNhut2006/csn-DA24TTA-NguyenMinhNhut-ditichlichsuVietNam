<?php
// Danh sách + thêm + sửa (?edit=id) + xóa địa phương trên cùng 1 trang.
require __DIR__ . '/../../src/bootstrap.php';
require_admin();

$editing = null;
if ($editId = input_int($_GET, 'edit')) {
    $editing = province_find($editId) ?? not_found();
}
$name = $editing['name'] ?? '';
$error = null;

if (is_post()) {
    csrf_verify();
    $id = input_int($_POST, 'id');

    if (input_str($_POST, 'action') === 'delete') {
        // Kiểm tra quan hệ trước khi xóa (DB cũng chặn bằng ON DELETE RESTRICT).
        $count = province_site_count($id);
        if ($count > 0) {
            flash('danger', "Không thể xóa: còn {$count} di tích thuộc địa phương này. Hãy chuyển hoặc xóa các di tích đó trước.");
        } else {
            province_delete($id);
            flash('success', 'Đã xóa địa phương.');
        }
        redirect('admin/provinces.php');
    }

    $name = input_str($_POST, 'name');
    $error = validate_name($name, 'Tên tỉnh/thành phố', 100, province_name_taken($name, $id));
    if ($error === null) {
        $id ? province_update($id, $name) : province_create($name);
        flash('success', $id ? 'Đã cập nhật địa phương.' : 'Đã thêm địa phương.');
        redirect('admin/provinces.php');
    }
}

render('admin/provinces', [
    'pageTitle' => 'Quản lý địa phương',
    'provinces' => province_all(),
    'editing' => $editing,
    'name' => $name,
    'error' => $error,
], 'admin');
