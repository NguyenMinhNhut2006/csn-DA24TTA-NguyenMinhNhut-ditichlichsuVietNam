<?php
declare(strict_types=1);

function image_list(int $siteId): array
{
    return query('SELECT * FROM heritage_images WHERE site_id = :site_id ORDER BY id', ['site_id' => $siteId])->fetchAll();
}

function image_find(int $id): ?array
{
    return query('SELECT * FROM heritage_images WHERE id = :id', ['id' => $id])->fetch() ?: null;
}

function image_create(int $siteId, string $filename): void
{
    query('INSERT INTO heritage_images (site_id, filename) VALUES (:site_id, :filename)',
        ['site_id' => $siteId, 'filename' => $filename]);
}

function image_delete(int $id): void
{
    query('DELETE FROM heritage_images WHERE id = :id', ['id' => $id]);
}
