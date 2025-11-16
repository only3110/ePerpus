<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

if (!is_admin()) { 
    header('Location: /perpustakaan/index.php'); 
    exit; 
}

if (!isset($_GET['id'])) {
    header("Location: books.php?msg=invalid");
    exit;
}

$id = intval($_GET['id']);

if (delete_book_by_id($pdo, $id)) {
    header("Location: books.php?msg=deleted");
} else {
    header("Location: books.php?msg=error");
}
exit;
?>