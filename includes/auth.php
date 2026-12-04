<?php
// Session Authentication Check
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$currentUser = [
    'id' => $_SESSION['user_id'],
    'username' => $_SESSION['username'] ?? 'admin',
    'full_name' => $_SESSION['full_name'] ?? 'System Administrator',
    'role' => $_SESSION['role'] ?? 'Admin',
    'email' => $_SESSION['email'] ?? 'admin@waste-segregator.edu'
];
?>
