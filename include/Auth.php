<?php
require_once __DIR__ . '/../database/config.php';
require_once __DIR__ . '/RBACHelper.php';

function auth_boot(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
            'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        ]);
        session_name('ourgreathome_portal');
        session_start();
    }
    RBACHelper::init($pdo = $GLOBALS['pdo'] ?? null);
}

function requireLogin(): void
{
    auth_boot();
    if (empty($_SESSION['user_id'])) {
        header('Location: ../views/login');
        exit;
    }
}

function currentUser(): array
{
    return [
        'id'    => (int)($_SESSION['user_id'] ?? 0),
        'name'  => $_SESSION['user_name'] ?? 'User',
        'email' => $_SESSION['email'] ?? '',
        'role'  => $_SESSION['role'] ?? '',
        'role_name' => $_SESSION['role_name'] ?? 'Staff',
    ];
}