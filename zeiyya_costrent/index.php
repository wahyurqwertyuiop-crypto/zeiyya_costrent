<?php
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    include 'login.php';
    exit;
}

if (($_SESSION['admin_role'] ?? '') === 'admin') {
    header('Location: admin/dashboard.php');
    exit;
}

header('Location: staf/dashboard.php');
exit;
