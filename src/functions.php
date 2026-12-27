<?php
/**
 * Các hàm tiện ích dùng chung toàn website.
 */

/** Thoát ký tự HTML. */
function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Đường dẫn URL tới thư mục public (tự nhận cả khi đặt trong htdocs/di-tich/public). */
function base_url(string $path = ''): string
{
    static $base = null;
    if ($base === null) {
        $public  = str_replace('\\', '/', realpath(__DIR__ . '/../public'));
        $docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
        if ($docRoot !== '' && stripos($public, $docRoot) === 0) {
            $base = substr($public, strlen($docRoot));
        } else {
            $base = preg_replace('#/admin$#', '', rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/\\'));
        }
        $base = '/' . trim($base, '/');
        $base = $base === '/' ? '' : $base;
    }
    return $base . '/' . ltrim($path, '/');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/* ---------------- Thông báo nhanh (flash) ---------------- */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    $list = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $list;
}

/* ---------------- Chống giả mạo form (CSRF) ---------------- */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function verify_csrf(): void
{
    if (!hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403); // Apache không nhận mã 419 nên dùng 403 để thông báo hiện ra
        header('Content-Type: text/html; charset=UTF-8');
        die('Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.');
    }
}

/* ---------------- Ảnh tải lên ---------------- */
function upload_dir(): string
{
    $dir = __DIR__ . '/../public/uploads/';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
    return $dir;
}

/**
 * Lưu một ảnh tải lên, trả về tên file mới.
 * Ném Exception với thông báo tiếng Việt nếu file không hợp lệ.
 */
function save_uploaded_image(array $file): string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Tải ảnh lên thất bại (mã lỗi ' . $file['error'] . ').');
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Ảnh quá lớn, tối đa 5MB.');
    }
    // Kiểu MIME được phép => đuôi file sẽ lưu
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $extToMime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
    $error = 'Chỉ chấp nhận ảnh JPG, PNG, WEBP hoặc GIF.';

    // 1. Đuôi file người dùng đặt phải là đuôi ảnh
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!isset($extToMime[$ext])) {
        throw new Exception($error);
    }
    // 2. Nội dung thật phải là ảnh: getimagesize() đọc phần đầu file, finfo đọc "chữ ký" của file
    $info = @getimagesize($file['tmp_name']);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if ($info === false || !isset($allowed[$info['mime']]) || $mime !== $info['mime']) {
        throw new Exception($error);
    }
    // 3. Đuôi file phải khớp với loại ảnh thật (không cho ảnh PNG đặt tên .jpg, v.v.)
    if ($extToMime[$ext] !== $mime) {
        throw new Exception('Đuôi file không khớp với nội dung ảnh.');
    }
    // 4. Không chấp nhận ảnh có chèn mã PHP (file "ảnh giả" kèm mã độc).
    //    Chỉ tìm "<?php": chuỗi ngắn như "<?=" vẫn có thể xuất hiện ngẫu nhiên trong dữ liệu ảnh nén thật.
    $content = file_get_contents($file['tmp_name']);
    if ($content === false || stripos($content, '<?php') !== false) {
        throw new Exception('File ảnh chứa mã không hợp lệ.');
    }
    // 5. Đặt tên mới ngẫu nhiên, đuôi lấy theo loại ảnh thật chứ không theo tên gốc
    $name = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], upload_dir() . $name)) {
        throw new Exception('Không lưu được ảnh lên máy chủ.');
    }
    return $name;
}

/** Chuẩn hóa mảng $_FILES nhiều file thành danh sách từng file. */
function normalize_files(array $files): array
{
    $out = [];
    if (!is_array($files['name'] ?? null)) {
        return [$files];
    }
    foreach ($files['name'] as $i => $name) {
        $out[] = [
            'name' => $name, 'type' => $files['type'][$i], 'tmp_name' => $files['tmp_name'][$i],
            'error' => $files['error'][$i], 'size' => $files['size'][$i],
        ];
    }
    return $out;
}

function delete_upload(?string $filename): void
{
    if ($filename && basename($filename) === $filename) {
        $path = upload_dir() . $filename;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

/* ---------------- Hiển thị ---------------- */

/* ---------------- Đường dẫn tiếng Việt ---------------- */

/** Bỏ dấu tiếng Việt, tạo chuỗi dùng trong đường dẫn: "Văn Miếu" -> "van-mieu". */
function slugify(string $text): string
{
    $text = mb_strtolower($text, 'UTF-8');
    $map = [
        'a' => 'àáạảãâầấậẩẫăằắặẳẵ', 'e' => 'èéẹẻẽêềếệểễ', 'i' => 'ìíịỉĩ',
        'o' => 'òóọỏõôồốộổỗơờớợởỡ', 'u' => 'ùúụủũưừứựửữ', 'y' => 'ỳýỵỷỹ', 'd' => 'đ',
    ];
    foreach ($map as $plain => $chars) {
        $text = preg_replace('/[' . $chars . ']/u', $plain, $text);
    }
    return trim(preg_replace('/[^a-z0-9]+/', '-', $text), '-');
}

/**
 * Đường dẫn thân thiện bằng tiếng Việt (được ánh xạ trong public/.htaccess).
 * VD: url('dang-nhap'), url('quan-tri/di-tich', ['loai' => 2])
 */
function url(string $path = '', array $query = []): string
{
    return base_url($path) . ($query ? '?' . http_build_query($query) : '');
}

/** Đường dẫn trang chi tiết: di-tich/4-van-mieu-quoc-tu-giam */
function site_url(array $site, string $anchor = ''): string
{
    return base_url('di-tich/' . (int)$site['id'] . '-' . slugify($site['name'] ?? '')) . $anchor;
}

/* ---------------- Hình kiến trúc ---------------- */

/** Hình minh họa kiến trúc phù hợp với loại di tích. */
function type_art(?string $typeName): string
{
    $n = mb_strtolower((string)$typeName);
    $file = match (true) {
        str_contains($n, 'cách mạng')  => 'cot-co',
        str_contains($n, 'kiến trúc')  => 'mai-dinh',
        str_contains($n, 'thắng cảnh') => 'non-nuoc',
        str_contains($n, 'khảo cổ')    => 'trong-dong',
        str_contains($n, 'lịch sử')    => 'ngo-mon',
        default                        => 'khue-van-cac',
    };
    return base_url('assets/img/' . $file . '.svg');
}

/** Hình minh họa cho một di tích: ưu tiên theo tên (Văn Miếu, Huế, chùa…), sau đó theo loại hình. */
function site_art(array $site): string
{
    $name = mb_strtolower($site['name'] ?? '');
    $byName = [
        'văn miếu' => 'khue-van-cac', 'quốc tử giám' => 'khue-van-cac',
        'một cột' => 'chua-mot-cot', 'diên hựu' => 'chua-mot-cot',
        'huế' => 'ngo-mon', 'hoàng thành' => 'ngo-mon', 'thành' => 'ngo-mon', 'kinh đô' => 'ngo-mon',
        'cột cờ' => 'cot-co', 'chiến trường' => 'cot-co', 'địa đạo' => 'cot-co',
        'đông sơn' => 'trong-dong', 'khảo cổ' => 'trong-dong',
        'vịnh' => 'non-nuoc', 'tràng an' => 'non-nuoc', 'động' => 'non-nuoc', 'núi' => 'non-nuoc', 'ao ' => 'non-nuoc',
        'chùa' => 'mai-dinh', 'đền' => 'mai-dinh', 'đình' => 'mai-dinh', 'miếu' => 'mai-dinh',
    ];
    foreach ($byName as $kw => $file) {
        if (str_contains($name . ' ', $kw)) {
            return base_url('assets/img/' . $file . '.svg');
        }
    }
    return type_art($site['type_name'] ?? null);
}

/** Ảnh bìa di tích; nếu chưa có ảnh thì vẽ công trình kiến trúc tiêu biểu (theo tên hoặc loại hình). */
function site_cover(array $site, string $class = ''): string
{
    if (!empty($site['thumbnail'])) {
        return '<img class="cover-img ' . e($class) . '" src="' . e(base_url('uploads/' . $site['thumbnail'])) . '" alt="' . e($site['name']) . '" loading="lazy">';
    }
    $tone = ((int)($site['type_id'] ?? 0)) % 5;
    return '<div class="cover-fallback tone-' . $tone . ' ' . e($class) . '" role="img" aria-label="' . e($site['name']) . '">'
         . '<img class="art" src="' . e(site_art($site)) . '" alt=""></div>';
}

/** Biểu tượng Bootstrap Icons theo tên loại di tích. */
function type_icon(string $typeName): string
{
    $n = mb_strtolower($typeName);
    return match (true) {
        str_contains($n, 'cách mạng')  => 'bi-flag-fill',
        str_contains($n, 'kiến trúc')  => 'bi-bank2',
        str_contains($n, 'thắng cảnh') => 'bi-tree-fill',
        str_contains($n, 'khảo cổ')    => 'bi-hourglass-split',
        default                        => 'bi-award-fill',
    };
}

function excerpt(?string $text, int $len = 140): string
{
    $text = trim(strip_tags((string)$text));
    return mb_strlen($text) > $len ? rtrim(mb_substr($text, 0, $len)) . '…' : $text;
}

function format_date(?string $datetime): string
{
    return $datetime ? date('d/m/Y', strtotime($datetime)) : '';
}

function stars(?float $rating): string
{
    $html = '<span class="stars" title="' . ($rating ? number_format($rating, 1) . '/5' : 'Chưa có đánh giá') . '">';
    for ($i = 1; $i <= 5; $i++) {
        $html .= '<i class="bi ' . ($rating >= $i ? 'bi-star-fill' : ($rating >= $i - 0.5 ? 'bi-star-half' : 'bi-star')) . '"></i>';
    }
    return $html . '</span>';
}

/** Chữ cái đầu làm avatar. */
function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name));
    $last = end($parts) ?: '?';
    return mb_strtoupper(mb_substr($last, 0, 1));
}

/** Liên kết phân trang, giữ nguyên các tham số lọc. */
function pagination(int $page, int $totalPages): string
{
    if ($totalPages <= 1) {
        return '';
    }
    $q = $_GET;
    $html = '<nav class="pager">';
    for ($i = 1; $i <= $totalPages; $i++) {
        $q['trang'] = $i;
        $html .= '<a class="' . ($i === $page ? 'active' : '') . '" href="?' . e(http_build_query($q)) . '">' . $i . '</a>';
    }
    return $html . '</nav>';
}
