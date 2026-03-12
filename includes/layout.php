<?php

declare(strict_types=1);
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/auth.php';

function renderHeader(string $title): void
{
    $me = user();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . htmlspecialchars($title . ' | ' . APP_NAME) . '</title>';
    echo '<link rel="stylesheet" href="/assets/css/styles.css">';
    echo '</head><body>';
    echo '<header class="topbar"><div><h1>' . APP_NAME . '</h1></div><nav>';
    if ($me) {
        echo '<span class="user-pill">' . htmlspecialchars($me['name']) . ' (' . htmlspecialchars($me['role']) . ')</span>';
        echo '<a href="/logout.php" class="btn ghost">Logout</a>';
    } else {
        echo '<a href="/login.php" class="btn">Login</a>';
    }
    echo '</nav></header><main class="container">';
}

function renderFooter(): void
{
    echo '</main><footer class="footer">© ' . date('Y') . ' ' . APP_NAME . '</footer></body></html>';
}

function flash(?string $message, string $type = 'info'): void
{
    if (!$message) {
        return;
    }
    echo '<div class="alert ' . htmlspecialchars($type) . '">' . htmlspecialchars($message) . '</div>';
}
