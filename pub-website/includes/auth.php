<?php
declare(strict_types=1);

if (!defined('ROOT_PATH')) {
    exit;
}

require_once __DIR__ . '/functions.php';

function is_logged_in(): bool
{
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Please sign in to access the admin area.');
        redirect('admin/login.php');
    }
}

function current_admin(): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    return $_SESSION['admin'] ?? null;
}

function admin_has_role(array $roles): bool
{
    $admin = current_admin();
    if ($admin === null) {
        return false;
    }
    return in_array($admin['role'], $roles, true);
}

function login_admin(array $admin): void
{
    session_regenerate_id(true);

    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin']    = [
        'id'        => $admin['id'],
        'username'  => $admin['username'],
        'full_name' => $admin['full_name'],
        'role'      => $admin['role'],
    ];
}

function attempt_login(string $username, string $password): bool
{
    $stmt = db()->prepare("SELECT * FROM admins WHERE username = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if (!$admin) {
        return false;
    }

    if (!password_verify($password, $admin['password_hash'])) {
        return false;
    }

    login_admin($admin);

    $update = db()->prepare('UPDATE admins SET last_login_at = NOW(), last_login_ip = ? WHERE id = ?');
    $update->execute([$_SERVER['REMOTE_ADDR'] ?? '', $admin['id']]);

    return true;
}

function logout_admin(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}