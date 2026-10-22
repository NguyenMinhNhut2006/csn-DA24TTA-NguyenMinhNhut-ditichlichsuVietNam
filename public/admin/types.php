<?php
// Danh sách + thêm + sửa (?edit=id) + xóa loại di tích trên cùng 1 trang.
require __DIR__ . '/../../src/bootstrap.php';
require_admin();

$editing = null;
if ($editId = input_int($_GET, 'edit')) {
    $editing = type_find($editId) ?? not_found();
}
$name = $editing['name'] ?? '';
$description = $editing['description'] ?? '';
$errors = [];

if (is_post()) {
    csrf_verify();
    $id = input_int($_POST, 'id');

    if (input_str($_POST, 'action') === 'delete') {
        $count = type_site_count($id);
        if ($count > 0) {
            flash('danger', "Không thể xóa: loại này đang được dùng cho {$count} di tích. Hãy đổi loại cho các di tích đó trước.");
        } else {
            type_delete($id);
            flash('success', 'Đã xóa loại di tích.');
        }
        redirect('admin/types.php');
    }

    $name = input_str($_POST, 'name');
    $description = input_str($_POST, 'description');
    if ($error = validate_name($name, 'Tên loại di tích', 100, type_name_taken($name, $id))) {
        $errors['name'] = $error;
    }
    if (mb_strlen($description) > 500) {
        $errors['description'] = 'Mô tả tối đa 500 ký tự.';
    }
    if (!$errors) {
        $desc = $description === '' ? null : $description;
        $id ? type_update($id, $name, $desc) : type_create($name, $desc);
        flash('success', $id ? 'Đã cập nhật loại di tích.' : 'Đã thêm loại di tích.');
        redirect('admin/types.php');
    }
}

render('admin/types', [
    'pageTitle' => 'Quản lý loại di tích',
    'types' => type_all(),
    'editing' => $editing,
    'name' => $name,
    'description' => $description,
    'errors' => $errors,
], 'admin');
