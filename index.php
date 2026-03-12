<?php

declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';

if (!isLoggedIn()) {
    header('Location: /login.php');
    exit;
}

$role = user()['role'];
$map = [
    'admin' => '/dashboards/admin.php',
    'teacher' => '/dashboards/teacher.php',
    'parent' => '/dashboards/parent.php',
];

header('Location: ' . ($map[$role] ?? '/login.php'));
