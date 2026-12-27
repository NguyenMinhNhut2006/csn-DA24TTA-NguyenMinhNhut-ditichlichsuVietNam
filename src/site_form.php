<?php
/**
 * Xử lý lưu di tích (dùng chung cho admin/site_add.php và admin/site_edit.php).
 * Trả về danh sách lỗi; nếu lưu thành công sẽ chuyển hướng luôn.
 */
function save_site_from_post(PDO $pdo, ?array $site): array
{
    verify_csrf();
    $errors = [];
    $f = [
        'name'         => trim($_POST['name'] ?? ''),
        'province_id'  => (int)($_POST['province_id'] ?? 0),
        'type_id'      => (int)($_POST['type_id'] ?? 0),
        'address'      => trim($_POST['address'] ?? ''),
        'summary'      => trim($_POST['summary'] ?? ''),
        'history'      => trim($_POST['history'] ?? ''),
        'significance' => trim($_POST['significance'] ?? ''),
        'description'  => trim($_POST['description'] ?? ''),
        'visit_info'   => trim($_POST['visit_info'] ?? ''),
        'source_url'   => trim($_POST['source_url'] ?? ''),
        'thumbnail_credit'     => trim($_POST['thumbnail_credit'] ?? ''),
        'thumbnail_credit_url' => trim($_POST['thumbnail_credit_url'] ?? ''),
        'latitude'     => trim($_POST['latitude'] ?? ''),
        'longitude'    => trim($_POST['longitude'] ?? ''),
        'is_featured'  => isset($_POST['is_featured']) ? 1 : 0,
    ];

    if ($f['name'] === '')    $errors[] = 'Vui lòng nhập tên di tích.';
    if ($f['address'] === '') $errors[] = 'Vui lòng nhập địa chỉ.';
    if ($f['summary'] === '') $errors[] = 'Vui lòng nhập tóm tắt ngắn.';
    if (mb_strlen($f['summary']) > 500) $errors[] = 'Tóm tắt tối đa 500 ký tự.';
    if (!$f['province_id'] || !$f['type_id']) $errors[] = 'Vui lòng chọn tỉnh/thành và loại di tích.';
    if ($f['source_url'] !== '' && !filter_var($f['source_url'], FILTER_VALIDATE_URL)) $errors[] = 'Đường dẫn nguồn không hợp lệ.';
    if ($f['thumbnail_credit_url'] !== '' && !filter_var($f['thumbnail_credit_url'], FILTER_VALIDATE_URL)) $errors[] = 'Đường dẫn nguồn ảnh không hợp lệ.';
    if (mb_strlen($f['thumbnail_credit']) > 255) $errors[] = 'Ghi chú nguồn ảnh tối đa 255 ký tự.';
    foreach (['latitude' => 90, 'longitude' => 180] as $k => $limit) {
        if ($f[$k] === '') {
            $f[$k] = null;
        } elseif (!is_numeric($f[$k]) || abs((float)$f[$k]) > $limit) {
            $errors[] = ($k === 'latitude' ? 'Vĩ độ' : 'Kinh độ') . ' không hợp lệ.';
        }
    }
    if ($errors) {
        return $errors;
    }

    // Ảnh đại diện
    $thumbnail = $site['thumbnail'] ?? null;
    $oldThumb = null;
    try {
        if (!empty($_FILES['thumbnail']['name'])) {
            $oldThumb = $thumbnail;
            $thumbnail = save_uploaded_image($_FILES['thumbnail']);
        } elseif (!empty($_POST['remove_thumbnail'])) {
            $oldThumb = $thumbnail;
            $thumbnail = null;
        }
    } catch (Exception $ex) {
        return [$ex->getMessage()];
    }

    $values = [
        $f['province_id'], $f['type_id'], $f['name'], $f['address'], $f['summary'],
        $f['history'] ?: null, $f['significance'] ?: null, $f['description'] ?: null, $f['visit_info'] ?: null,
        $thumbnail, $f['latitude'], $f['longitude'], $f['source_url'] ?: null, $f['is_featured'],
        $f['thumbnail_credit'] ?: null, $f['thumbnail_credit_url'] ?: null,
    ];
    if ($site) {
        $sql = 'UPDATE heritage_sites SET province_id=?, type_id=?, name=?, address=?, summary=?, history=?, significance=?,
                description=?, visit_info=?, thumbnail=?, latitude=?, longitude=?, source_url=?, is_featured=?,
                thumbnail_credit=?, thumbnail_credit_url=? WHERE id=?';
        $values[] = $site['id'];
        $pdo->prepare($sql)->execute($values);
        $id = (int)$site['id'];
    } else {
        $sql = 'INSERT INTO heritage_sites (province_id, type_id, name, address, summary, history, significance,
                description, visit_info, thumbnail, latitude, longitude, source_url, is_featured, thumbnail_credit, thumbnail_credit_url)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
        $pdo->prepare($sql)->execute($values);
        $id = (int)$pdo->lastInsertId();
    }
    delete_upload($oldThumb);

    // Xóa ảnh thư viện được đánh dấu
    $removeIds = array_map('intval', $_POST['remove_images'] ?? []);
    if ($removeIds) {
        $in = implode(',', array_fill(0, count($removeIds), '?'));
        $st = $pdo->prepare("SELECT id, filename FROM heritage_images WHERE site_id = ? AND id IN ($in)");
        $st->execute(array_merge([$id], $removeIds));
        foreach ($st->fetchAll() as $img) {
            $pdo->prepare('DELETE FROM heritage_images WHERE id = ?')->execute([$img['id']]);
            delete_upload($img['filename']);
        }
    }

    // Cập nhật chú thích và nguồn của ảnh thư viện
    $upd = $pdo->prepare('UPDATE heritage_images SET caption = ?, credit = ? WHERE id = ? AND site_id = ?');
    foreach ((array)($_POST['img_caption'] ?? []) as $imgId => $cap) {
        $cred = (string)($_POST['img_credit'][$imgId] ?? '');
        $upd->execute([mb_substr(trim((string)$cap), 0, 255) ?: null, mb_substr(trim($cred), 0, 255) ?: null, (int)$imgId, $id]);
    }

    // Thêm ảnh thư viện mới
    $failed = 0;
    if (!empty($_FILES['gallery']['name'][0])) {
        foreach (normalize_files($_FILES['gallery']) as $file) {
            try {
                $name = save_uploaded_image($file);
                $pdo->prepare('INSERT INTO heritage_images (site_id, filename) VALUES (?, ?)')->execute([$id, $name]);
            } catch (Exception $ex) {
                $failed++;
            }
        }
    }

    flash('success', $site ? 'Đã lưu thay đổi cho “' . $f['name'] . '”.' : 'Đã thêm di tích “' . $f['name'] . '”.');
    if ($failed) {
        flash('warning', "Có $failed ảnh thư viện không hợp lệ nên đã bị bỏ qua.");
    }
    redirect(base_url('quan-tri/sua-di-tich?id=' . $id));
}
