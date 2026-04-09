<?php
require_once __DIR__ . '/config.php';

function requireLogin(array $roles = []): void {
    if (!isset($_SESSION['admin_id'])) {
        header('Location: ../login.php');
        exit;
    }

    if ($roles && !in_array($_SESSION['admin_role'] ?? '', $roles, true)) {
        header('Location: ' . (($_SESSION['admin_role'] ?? '') === 'admin' ? '../admin/dashboard.php' : '../staf/dashboard.php') . '?forbidden=1');
        exit;
    }
}
