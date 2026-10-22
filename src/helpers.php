<?php
declare(strict_types=1);

/** Escape dữ liệu trước khi in ra HTML (chống XSS). Dùng cho cả nội dung và thuộc tính. */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Tạo URL tính từ thư mục public, ví dụ url('sites.php'). */
function url(string $path = ''): string
{
    return rtrim((string) config('base_url'), '/') . '/' . ltrim($path, '/');
}

/** URL ảnh đã tải lên; dùng ảnh mặc định nếu chưa có. */
function image_url(?string $filename): string
{
    return $filename ? url('uploads/' . $filename) : url('assets/img/placeholder.svg');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/** Đọc số nguyên dương từ mảng input ($_GET/$_POST); trả 0 nếu không hợp lệ. */
function input_int(array $source, string $key): int
{
    $value = filter_var($source[$key] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $value === false ? 0 : $value;
}

/** Đọc chuỗi đã trim từ mảng input; trả '' nếu thiếu hoặc không phải chuỗi. */
function input_str(array $source, string $key): string
{
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** Thông báo hiển thị 1 lần sau khi chuyển trang (mẫu Post/Redirect/Get). */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

// ---------- CSRF ----------
function csrf_token(): string
{
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Gọi ở đầu mọi xử lý POST. Token sai => dừng, không thay đổi dữ liệu. */
function csrf_verify(): void
{
    if (!hash_equals(csrf_token(), input_str($_POST, 'csrf_token'))) {
        http_response_code(400);
        exit('Phiên làm việc không hợp lệ hoặc đã hết hạn. Vui lòng tải lại trang và thử lại.');
    }
}

// ---------- Giao diện ----------
/** Hiển thị template kèm layout. $data trở thành các biến trong template. */
function render(string $view, array $data = [], string $layout = 'public'): void
{
    extract($data);
    require TEMPLATE_DIR . "/layout/{$layout}_header.php";
    require TEMPLATE_DIR . "/{$view}.php";
    require TEMPLATE_DIR . "/layout/{$layout}_footer.php";
}

function not_found(): never
{
    http_response_code(404);
    render('public/not_found', ['pageTitle' => 'Không tìm thấy']);
    exit;
}

/** Tính thông tin phân trang. */
function paginate(int $total, int $perPage, int $page): array
{
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min(max(1, $page), $pages);
    return ['page' => $page, 'pages' => $pages, 'offset' => ($page - 1) * $perPage, 'per_page' => $perPage];
}
