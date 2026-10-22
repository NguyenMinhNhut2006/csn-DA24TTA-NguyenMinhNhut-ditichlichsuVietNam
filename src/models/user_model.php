<?php
declare(strict_types=1);

function user_find_by_username(string $username): ?array
{
    return query('SELECT * FROM users WHERE username = :username', ['username' => $username])->fetch() ?: null;
}

function user_create(string $username, string $password): void
{
    query(
        'INSERT INTO users (username, password_hash, role) VALUES (:username, :hash, :role)',
        ['username' => $username, 'hash' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'admin']
    );
}
