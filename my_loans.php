<?php
// my_loans.php
require_once 'config.php';
require_login();
$user = current_user();

$stmt = $pdo->prepare("SELECT l.*, b.title, b.authors FROM loans l JOIN books b ON l.book_id=b.id WHERE l.user_id = :uid ORDER BY l.borrowed_at DESC");
$stmt->execute([':uid'=>$user['id']]);
$loans = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Pinjaman Saya</title>
<link rel="stylesheet" href="assets/css/styles.css"></head><body>
<div class="container">
  <h1>Pinjaman Saya</h1>
  <p><a href="index.php">&larr; Kembali</a></p>
  <table class="table">
    <tr><th>Buku</th><th>Dipinjam</th><th>Jatuh Tempo</th><th>Dikembalikan</th><th>Status</th></tr>
    <?php foreach($loans as $l): ?>
      <tr>
        <td><?=htmlspecialchars($l['title'])?><br><small><?=htmlspecialchars($l['authors'])?></small></td>
        <td><?=htmlspecialchars($l['borrowed_at'])?></td>
        <td><?=htmlspecialchars($l['due_date'])?></td>
        <td><?= $l['returned_at'] ? htmlspecialchars($l['returned_at']) : '-' ?></td>
        <td><?=htmlspecialchars($l['status'])?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
</body></html>
