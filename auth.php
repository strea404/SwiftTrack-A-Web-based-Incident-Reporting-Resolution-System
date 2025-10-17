<?php
session_start();
require_once __DIR__ . '/db.php';

function current_user(): ?array {
    if (!isset($_SESSION['user_id'])) return null;
    return [
        'id' => (int)$_SESSION['user_id'],
        'name' => (string)$_SESSION['user_name'],
        'role' => (string)$_SESSION['role'],
    ];
}

function require_login(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}

function require_admin(): void {
    require_login();
    if (($_SESSION['role'] ?? 'user') !== 'admin') {
        http_response_code(403);
        echo 'Forbidden';
        exit;
    }
}
