<?php
// Thêm mới (không có ?id) hoặc chỉnh sửa (?id=...) di tích.
require __DIR__ . '/../../src/bootstrap.php';
require_admin();

$id = input_int($_GET, 'id');
$site = $id ? site_find($id) : null;
if ($id && $site === null) {
    not_found();
}

$errors = [];
$form = $site ?? ['is_featured' => 0, 'province_id' => 0, 'type_id' => 0];

if (is_post()) {
    csrf_verify();
    [$data, $errors] = validate_site($_POST);
    $thumbnail = $_FILES['thumbnail'] ?? ['error' => UPLOAD_ERR_NO_FILE];
    if ($uploadError = image_upload_error($thumbnail)) {
        $errors['thumbnail'] = $uploadError;
    }

    if (!$errors) {
        $oldThumbnail = $site['thumbnail'] ?? null;
        $data['thumbnail'] = $oldThumbnail;
        if ($thumbnail['error'] === UPLOAD_ERR_OK) {
            $data['thumbnail'] = save_image_upload($thumbnail);
        }
        try {
            $site ? site_update($id, $data) : site_create($data);
        } catch (Throwable $e) {
            // Ghi DB lỗi thì xóa ảnh vừa lưu để không để lại file rác.
            if ($data['thumbnail'] !== $oldThumbnail) {
                delete_upload($data['thumbnail']);
            }
            throw $e;
        }
        if ($data['thumbnail'] !== $oldThumbnail) {
            delete_upload($oldThumbnail);
        }
        flash('success', $site ? 'Đã cập nhật di tích.' : 'Đã thêm di tích mới.');
        redirect('admin/sites.php');
    }
    // Có lỗi: giữ lại dữ liệu người dùng vừa nhập để hiển thị lại.
    $form = $data + ($site ?? []);
}

render('admin/site_form', [
    'pageTitle' => $site ? 'Sửa di tích' : 'Thêm di tích',
    'site' => $site,
    'form' => $form,
    'errors' => $errors,
    'provinces' => province_all(),
    'types' => type_all(),
], 'admin');
