<?php
// admin/index.php
require_once __DIR__ . '/../config.php';
if (!is_admin()) { header('Location: /perpustakaan/index.php'); exit; }
?>
<!doctype html>
<html>
  <head>
    <meta charset="utf-8"><title>Admin - Dashboard</title>
    <link rel="stylesheet" href="../assets/css/styles.css">
  </head>
  <body>
    <div class="container">
      <h1>Admin Dashboard</h1>
      <ul>
        <li><a href="add_book.php">Tambah Buku (ISBN via Open Library)</a></li>
        <li><a href="books.php">Kelola Buku</a></li>
        <li><a href="/perpustakaan/index.php">Kembali ke situs publik</a></li>
      </ul>
    </div>
  </body>
</html>
