<?php

declare(strict_types=1);
require_once __DIR__ . '/../db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool
{
    return user() !== null;
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();
    if ((user()['role'] ?? '') !== $role) {
        http_response_code(403);
        echo 'Unauthorized';
        exit;
    }
}

function login(string $email, string $password): bool
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $found = $stmt->fetch();

    if (!$found || !password_verify($password, $found['password_hash'])) {
        return false;
    }

    $_SESSION['user'] = [
        'id' => (int) $found['id'],
        'name' => $found['name'],
        'email' => $found['email'],
        'role' => $found['role'],
    ];

    return true;
}

function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
