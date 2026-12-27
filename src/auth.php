<?php
/**
 * Phiên đăng nhập & phân quyền dùng chung cho trang người dùng và trang quản trị.
 * Vai trò: 'admin' (quản trị) và 'user' (người dùng thường).
 */
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}

/** Lưu thông tin người dùng vào phiên sau khi đăng nhập thành công. */
function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'        => (int)$user['id'],
        'username'  => $user['username'],
        'full_name' => $user['full_name'] ?: $user['username'],
        'role'      => $user['role'],
    ];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/** Bắt buộc đăng nhập (trang người dùng). */
function require_login(): void
{
    if (!is_logged_in()) {
        flash('warning', 'Vui lòng đăng nhập để tiếp tục.');
        redirect(base_url('dang-nhap?next=' . urlencode($_SERVER['REQUEST_URI'])));
    }
}

/** Bắt buộc quyền quản trị (gắn ở đầu các trang admin). */
function require_admin(): void
{
    if (!is_admin()) {
        redirect(base_url('quan-tri/dang-nhap'));
    }
}
