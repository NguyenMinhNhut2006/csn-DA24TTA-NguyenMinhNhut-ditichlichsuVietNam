<?php
/** Nạp mọi thứ một trang cần: kết nối CSDL, hàm tiện ích, phiên đăng nhập. */
date_default_timezone_set('Asia/Ho_Chi_Minh');
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/site_info.php';

define('TEMPLATES', __DIR__ . '/../templates');

/** Danh sách 34 tỉnh thành theo thứ tự miền Bắc → Trung → Nam. */
function all_provinces(PDO $pdo): array
{
    static $cache = null;
    return $cache ??= $pdo->query('SELECT * FROM provinces ORDER BY sort_order, name')->fetchAll();
}

/** Các thẻ <option> tỉnh thành, nhóm theo miền. */
function province_options(PDO $pdo, int $selected = 0): string
{
    $html = '';
    $group = null;
    foreach (all_provinces($pdo) as $p) {
        $region = $p['region'] ?: 'Khác';
        if ($region !== $group) {
            $html .= ($group !== null ? '</optgroup>' : '') . '<optgroup label="' . e($region) . '">';
            $group = $region;
        }
        $html .= '<option value="' . $p['id'] . '"' . ((int)$p['id'] === $selected ? ' selected' : '') . '>'
               . e($p['name']) . '</option>';
    }
    return $html . ($group !== null ? '</optgroup>' : '');
}

/** Câu SELECT chuẩn lấy di tích kèm tên tỉnh, loại, điểm đánh giá trung bình. */
function site_query(string $where = '1', string $order = 's.id DESC', string $limit = ''): string
{
    return "SELECT s.*, p.name AS province_name, p.kind AS province_kind, p.merged_from AS province_merged, t.name AS type_name,
                   (SELECT ROUND(AVG(c.rating), 1) FROM comments c WHERE c.site_id = s.id AND c.is_hidden = 0 AND c.rating IS NOT NULL) AS avg_rating,
                   (SELECT COUNT(*) FROM comments c WHERE c.site_id = s.id AND c.is_hidden = 0) AS comment_count,
                   (SELECT COUNT(*) FROM comments c WHERE c.site_id = s.id AND c.is_hidden = 0 AND c.rating IS NOT NULL) AS rating_count
            FROM heritage_sites s
            JOIN provinces p ON p.id = s.province_id
            JOIN heritage_types t ON t.id = s.type_id
            WHERE $where
            ORDER BY $order " . ($limit ? "LIMIT $limit" : '');
}

/** Danh sách id di tích mà người dùng hiện tại đã yêu thích. */
function user_favorite_ids(PDO $pdo): array
{
    if (!is_logged_in()) {
        return [];
    }
    $st = $pdo->prepare('SELECT site_id FROM favorites WHERE user_id = ?');
    $st->execute([current_user()['id']]);
    return array_map('intval', $st->fetchAll(PDO::FETCH_COLUMN));
}
