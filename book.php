<?php
// book.php
require_once 'config.php';
require_login();

$user = current_user();
$book_id = intval($_GET['id'] ?? 0);
if (!$book_id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id LIMIT 1");
$stmt->execute([':id'=>$book_id]);
$book = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$book) { echo "Buku tidak ditemukan."; exit; }

// handle borrow
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['borrow'])) {
        // check availability
        if ($book['copies_available'] <= 0) {
            $message = "Maaf, tidak ada salinan tersedia.";
        } else {
            // create loan
            $due = date('Y-m-d', strtotime('+14 days')); // default 14 hari
            $stmt = $pdo->prepare("INSERT INTO loans (user_id, book_id, due_date) VALUES (:u, :b, :d)");
            $stmt->execute([':u'=>$user['id'], ':b'=>$book_id, ':d'=>$due]);

            // update copies
            $stmt = $pdo->prepare("UPDATE books SET copies_available = copies_available - 1 WHERE id = :id");
            $stmt->execute([':id'=>$book_id]);

            $message = "Berhasil meminjam. Jatuh tempo: $due";
            // refresh book data
            $stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id LIMIT 1");
            $stmt->execute([':id'=>$book_id]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } elseif (isset($_POST['return'])) {
        // find user's active loan for this book
        $stmt = $pdo->prepare("SELECT * FROM loans WHERE user_id = :u AND book_id = :b AND returned_at IS NULL LIMIT 1");
        $stmt->execute([':u'=>$user['id'], ':b'=>$book_id]);
        $loan = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($loan) {
            $stmt = $pdo->prepare("UPDATE loans SET returned_at = NOW(), status = 'returned' WHERE id = :id");
            $stmt->execute([':id'=>$loan['id']]);

            $stmt = $pdo->prepare("UPDATE books SET copies_available = copies_available + 1 WHERE id = :id");
            $stmt->execute([':id'=>$book_id]);

            $message = "Buku dikembalikan. Terima kasih.";
            $stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id LIMIT 1");
            $stmt->execute([':id'=>$book_id]);
            $book = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $message = "Tidak ada pinjaman aktif Anda untuk buku ini.";
        }
    }
}

// check if user has active loan
$stmt = $pdo->prepare("SELECT COUNT(*) FROM loans WHERE user_id = :u AND book_id = :b AND returned_at IS NULL");
$stmt->execute([':u'=>$user['id'], ':b'=>$book_id]);
$has_active = $stmt->fetchColumn() > 0;
?>
<!doctype html>
<html><head><meta charset="utf-8"><title><?=htmlspecialchars($book['title'])?></title>
<link rel="stylesheet" href="assets/css/styles.css"></head>
<body>
<div class="container">
  <a href="index.php">&larr; Kembali</a>
  <h2><?=htmlspecialchars($book['title'])?></h2>
  <p><?=htmlspecialchars($book['authors'])?></p>
  <?php if($book['cover_url']): ?><img class="detail-cover" src="<?=htmlspecialchars($book['cover_url'])?>" alt="cover"><?php endif; ?>
  <p>Publisher: <?=htmlspecialchars($book['publisher'])?> | Tahun: <?=htmlspecialchars($book['year'])?></p>
  <p>Stok tersedia: <?=intval($book['copies_available'])?> / <?=intval($book['copies_total'])?></p>

  <?php if($message): ?><div class="alert"><?=htmlspecialchars($message)?></div><?php endif; ?>

  <form method="post">
    <?php if($has_active): ?>
      <button type="submit" name="return">Kembalikan Buku</button>
    <?php else: ?>
      <button type="submit" name="borrow" <?=($book['copies_available']<=0)?'disabled':''?>>Pinjam Buku</button>
    <?php endif; ?>
  </form>
</div>
</body></html>
