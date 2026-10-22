<?php
declare(strict_types=1);

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function attempt_login(string $username, string $password): bool
{
    $user = user_find_by_username($username);
    if ($user === null || !password_verify($password, $user['password_hash'])) {
        return false;
    }
    // Đổi session ID sau khi đăng nhập để chống tấn công session fixation.
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']];
    return true;
}

function logout(): void
{
    $_SESSION = [];
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    session_destroy();
}

/** Đặt ở đầu mọi trang quản trị: chưa đăng nhập hoặc không phải admin => về trang đăng nhập. */
function require_admin(): void
{
    if ((current_user()['role'] ?? '') !== 'admin') {
        redirect('admin/login.php');
    }
}
