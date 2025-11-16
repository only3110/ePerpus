<?php
// create_admin.php
require_once 'config.php';

$adminUser = 'admin';
$adminPass = password_hash('admin123', PASSWORD_DEFAULT);
$name = 'Administrator';

try {
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password, name, is_admin) VALUES (:u, :p, :n, 1)");
    $stmt->execute([':u'=>$adminUser, ':p'=>$adminPass, ':n'=>$name]);

    $stmt2 = $pdo->prepare("INSERT IGNORE INTO users (username, password, name, is_admin) VALUES (:u, :p, :n, 0)");
    $stmt2->execute([':u'=>'student', ':p'=>password_hash('student123', PASSWORD_DEFAULT), ':n'=>'Student User']);

    echo "Admin and sample user ensured. Admin username: admin, password: admin123 (change immediately!).";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
