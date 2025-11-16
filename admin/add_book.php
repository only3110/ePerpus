<?php
// admin/add_book.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';
if (!is_admin()) { header('Location: /perpustakaan/index.php'); exit; }

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isbn = trim($_POST['isbn'] ?? '');
    $copies = intval($_POST['copies'] ?? 1);
    if (!$isbn) $message = "Masukkan ISBN.";
    else {
        $meta = fetch_book_by_isbn($isbn);
        if (!$meta) {
            $message = "Data ISBN tidak ditemukan di Open Library. Anda dapat mengisi manual.";
            // optionally allow manual entry: fallback to posted title/author if given
            $meta = [
                'isbn'=>$isbn,
                'title'=>$_POST['title'] ?? 'Unknown Title',
                'authors'=>$_POST['authors'] ?? '',
                'publisher'=>$_POST['publisher'] ?? '',
                'year'=>$_POST['year'] ?? null,
                'cover_url'=>null
            ];
        }
        $meta['copies_total'] = $copies;
        $meta['copies_available'] = $copies;
        add_book_to_db($pdo, $meta);
        $message = "Buku berhasil ditambahkan: " . htmlspecialchars($meta['title']);
    }
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Tambah Buku</title>
<link rel="stylesheet" href="../assets/css/styles.css"></head><body>
<div class="container">
  <a href="index.php">&larr; Admin</a>
  <h1>Tambah Buku (ISBN -> Open Library)</h1>
  <?php if($message): ?><div class="alert"><?= $message ?></div><?php endif; ?>
  <form method="post">
    <label>ISBN<br><input name="isbn" required></label><br>
    <label>Jumlah Salinan (copies)<br><input name="copies" type="number" value="1" min="1" required></label><br>
    <button type="submit">Ambil metadata & Tambah</button>
  </form>
  <p>Jika Open Library tidak menemukan metadata, Anda dapat menambah buku manual di halaman Kelola Buku.</p>
</div>
</body></html>
