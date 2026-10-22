<?php
declare(strict_types=1);

/** Danh sách loại di tích kèm số di tích của mỗi loại. */
function type_all(): array
{
    return query(
        'SELECT t.id, t.name, t.description, COUNT(s.id) AS site_count
         FROM heritage_types t LEFT JOIN heritage_sites s ON s.type_id = t.id
         GROUP BY t.id, t.name, t.description ORDER BY t.name'
    )->fetchAll();
}

function type_find(int $id): ?array
{
    return query('SELECT * FROM heritage_types WHERE id = :id', ['id' => $id])->fetch() ?: null;
}

function type_name_taken(string $name, int $exceptId = 0): bool
{
    return (bool) query(
        'SELECT 1 FROM heritage_types WHERE name = :name AND id <> :id',
        ['name' => $name, 'id' => $exceptId]
    )->fetchColumn();
}

function type_site_count(int $id): int
{
    return (int) query('SELECT COUNT(*) FROM heritage_sites WHERE type_id = :id', ['id' => $id])->fetchColumn();
}

function type_create(string $name, ?string $description): void
{
    query('INSERT INTO heritage_types (name, description) VALUES (:name, :description)',
        ['name' => $name, 'description' => $description]);
}

function type_update(int $id, string $name, ?string $description): void
{
    query('UPDATE heritage_types SET name = :name, description = :description WHERE id = :id',
        ['name' => $name, 'description' => $description, 'id' => $id]);
}

function type_delete(int $id): void
{
    query('DELETE FROM heritage_types WHERE id = :id', ['id' => $id]);
}
