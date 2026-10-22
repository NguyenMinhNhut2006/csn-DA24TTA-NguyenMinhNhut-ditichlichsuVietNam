<?php
declare(strict_types=1);

/** Danh sách tỉnh kèm số di tích của mỗi tỉnh. */
function province_all(): array
{
    return query(
        'SELECT p.id, p.name, COUNT(s.id) AS site_count
         FROM provinces p LEFT JOIN heritage_sites s ON s.province_id = p.id
         GROUP BY p.id, p.name ORDER BY p.name'
    )->fetchAll();
}

function province_find(int $id): ?array
{
    return query('SELECT * FROM provinces WHERE id = :id', ['id' => $id])->fetch() ?: null;
}

function province_name_taken(string $name, int $exceptId = 0): bool
{
    return (bool) query(
        'SELECT 1 FROM provinces WHERE name = :name AND id <> :id',
        ['name' => $name, 'id' => $exceptId]
    )->fetchColumn();
}

function province_site_count(int $id): int
{
    return (int) query('SELECT COUNT(*) FROM heritage_sites WHERE province_id = :id', ['id' => $id])->fetchColumn();
}

function province_create(string $name): void
{
    query('INSERT INTO provinces (name) VALUES (:name)', ['name' => $name]);
}

function province_update(int $id, string $name): void
{
    query('UPDATE provinces SET name = :name WHERE id = :id', ['name' => $name, 'id' => $id]);
}

function province_delete(int $id): void
{
    query('DELETE FROM provinces WHERE id = :id', ['id' => $id]);
}
