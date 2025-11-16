<?php
// config.php
session_start();

$DB_HOST = '127.0.0.1';
$DB_NAME = 'perpustakaan';
$DB_USER = 'root';
$DB_PASS = 'KerupuKriuk1010'; // isi sesuai setup Anda

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// helper to check login
function current_user() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}

function require_login() {
    if (!current_user()) {
        header('Location: /perpustakaan/login.php');
        exit;
    }
}

function is_admin() {
    $u = current_user();
    return $u && isset($u['is_admin']) && $u['is_admin'] == 1;
}
