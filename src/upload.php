<?php
declare(strict_types=1);

// Kiểu ảnh cho phép => phần mở rộng sẽ lưu. Xác định bằng nội dung file, không tin tên file.
const ALLOWED_IMAGE_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

/** Trả về thông báo lỗi nếu file không hợp lệ, null nếu hợp lệ hoặc không chọn file. */
function image_upload_error(array $file): ?string
{
    if (!is_int($file['error'] ?? null)) {
        return 'Dữ liệu tải lên không hợp lệ.';
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $maxMb = config('upload_max_bytes') / 1024 / 1024;
    if (in_array($file['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $file['size'] > config('upload_max_bytes')) {
        return "Ảnh \"{$file['name']}\" vượt quá {$maxMb}MB.";
    }
    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
        return 'Tải ảnh thất bại, vui lòng thử lại.';
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset(ALLOWED_IMAGE_TYPES[$mime]) || getimagesize($file['tmp_name']) === false) {
        return "File \"{$file['name']}\" không phải ảnh JPG, PNG hoặc WEBP.";
    }
    return null;
}

/** Lưu file đã được kiểm tra; trả về tên file ngẫu nhiên (không dùng tên gốc của người dùng). */
function save_image_upload(array $file): string
{
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $filename = bin2hex(random_bytes(16)) . '.' . ALLOWED_IMAGE_TYPES[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $filename)) {
        throw new RuntimeException('Không lưu được file ảnh vào thư mục uploads.');
    }
    return $filename;
}

function delete_upload(?string $filename): void
{
    // basename() chặn đường dẫn kiểu "../config.php"
    if ($filename && basename($filename) === $filename && is_file(UPLOAD_DIR . '/' . $filename)) {
        unlink(UPLOAD_DIR . '/' . $filename);
    }
}

/** Chuyển $_FILES['field'] dạng nhiều file (name="field[]") thành danh sách từng file. */
function uploaded_files(string $field): array
{
    $files = $_FILES[$field] ?? null;
    if (!is_array($files['name'] ?? null)) {
        return [];
    }
    $list = [];
    foreach ($files['name'] as $i => $name) {
        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $list[] = ['name' => $name, 'tmp_name' => $files['tmp_name'][$i], 'size' => $files['size'][$i], 'error' => $files['error'][$i]];
    }
    return $list;
}
