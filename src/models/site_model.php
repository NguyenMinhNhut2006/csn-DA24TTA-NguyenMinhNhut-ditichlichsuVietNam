<?php
declare(strict_types=1);

const SITE_SELECT = 'SELECT s.*, p.name AS province_name, t.name AS type_name
    FROM heritage_sites s
    JOIN provinces p ON p.id = s.province_id
    JOIN heritage_types t ON t.id = s.type_id';

// Các cột được phép ghi khi thêm/sửa (khớp với dữ liệu trả về từ validate_site + thumbnail).
const SITE_FIELDS = ['province_id', 'type_id', 'name', 'address', 'summary', 'history', 'significance',
    'description', 'visit_info', 'thumbnail', 'latitude', 'longitude', 'source_url', 'is_featured'];

/**
 * Ghép điều kiện WHERE từ bộ lọc. Chỉ thêm điều kiện nào người dùng có nhập,
 * nên các bộ lọc kết hợp được với nhau.
 * $filters: ['q' => tên, 'province_id' => int, 'type_id' => int]
 */
function site_where(array $filters, array &$params): string
{
    $where = [];
    if (($filters['q'] ?? '') !== '') {
        $where[] = 's.name LIKE :q';
        // Escape ký tự đặc biệt của LIKE để "%" người dùng gõ được hiểu là ký tự thường.
        $params['q'] = '%' . addcslashes($filters['q'], '%_\\') . '%';
    }
    if (!empty($filters['province_id'])) {
        $where[] = 's.province_id = :province_id';
        $params['province_id'] = $filters['province_id'];
    }
    if (!empty($filters['type_id'])) {
        $where[] = 's.type_id = :type_id';
        $params['type_id'] = $filters['type_id'];
    }
    return $where ? 'WHERE ' . implode(' AND ', $where) : '';
}

function site_count(array $filters = []): int
{
    $params = [];
    $sql = 'SELECT COUNT(*) FROM heritage_sites s ' . site_where($filters, $params);
    return (int) query($sql, $params)->fetchColumn();
}

function site_search(array $filters, int $limit, int $offset): array
{
    $params = ['limit' => $limit, 'offset' => $offset];
    $sql = SITE_SELECT . ' ' . site_where($filters, $params)
        . ' ORDER BY s.created_at DESC, s.id DESC LIMIT :limit OFFSET :offset';
    return query($sql, $params)->fetchAll();
}

function site_featured(int $limit): array
{
    return query(SITE_SELECT . ' WHERE s.is_featured = 1 ORDER BY s.updated_at DESC, s.id DESC LIMIT :limit',
        ['limit' => $limit])->fetchAll();
}

function site_latest(int $limit): array
{
    return site_search([], $limit, 0);
}

function site_find(int $id): ?array
{
    return query(SITE_SELECT . ' WHERE s.id = :id', ['id' => $id])->fetch() ?: null;
}

function site_create(array $data): int
{
    $columns = implode(', ', SITE_FIELDS);
    $placeholders = ':' . implode(', :', SITE_FIELDS);
    query("INSERT INTO heritage_sites ($columns) VALUES ($placeholders)", site_params($data));
    return (int) db()->lastInsertId();
}

function site_update(int $id, array $data): void
{
    $sets = implode(', ', array_map(fn ($f) => "$f = :$f", SITE_FIELDS));
    query("UPDATE heritage_sites SET $sets WHERE id = :id", site_params($data) + ['id' => $id]);
}

function site_delete(int $id): void
{
    query('DELETE FROM heritage_sites WHERE id = :id', ['id' => $id]);
}

/** Lấy đúng các cột trong SITE_FIELDS, thiếu cột nào sẽ báo lỗi ngay thay vì ghi sai. */
function site_params(array $data): array
{
    $params = [];
    foreach (SITE_FIELDS as $field) {
        if (!array_key_exists($field, $data)) {
            throw new InvalidArgumentException("Thiếu dữ liệu cột $field");
        }
        $params[$field] = $data[$field];
    }
    return $params;
}
