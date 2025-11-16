<?php
// admin/books.php
require_once __DIR__ . '/../config.php';
if (!is_admin()) { header('Location: /perpustakaan/index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $total = intval($_POST['copies_total']);
    $available = intval($_POST['copies_available']);
    $stmt = $pdo->prepare("UPDATE books SET copies_total = :t, copies_available = :a WHERE id = :id");
    $stmt->execute([':t'=>$total, ':a'=>$available, ':id'=>$id]);
    $msg = "Diperbarui.";
}

$stmt = $pdo->query("SELECT * FROM books ORDER BY title");
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Kelola Buku</title>
<link rel="stylesheet" href="../assets/css/styles.css"></head><body>
<div class="container">
  <a href="index.php">&larr; Admin</a>
  <h1>Kelola Buku</h1>
  <?php if(!empty($msg)) echo "<div class='alert'>".htmlspecialchars($msg)."</div>"; ?>
  <table class="table">
    <tr><th>Judul</th><th>ISBN</th><th>Stok total</th><th>Stok tersedia</th><th>Aksi</th></tr>
    <?php foreach($books as $b): ?>
      <tr>
        <td><?=htmlspecialchars($b['title'])?></td>
        <td><?=htmlspecialchars($b['isbn'])?></td>
        <td>
          <form method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?=intval($b['id'])?>">
            <input type="number" name="copies_total" value="<?=intval($b['copies_total'])?>" min="0" style="width:70px;">
        </td>
        <td>
            <input type="number" name="copies_available" value="<?=intval($b['copies_available'])?>" min="0" style="width:70px;">
        </td>
        <td>
            <a class = "btn-delete" href="delete_book.php?id=<?= $b['id']; ?>" 
              onclick="return confirm('Yakin ingin menghapus buku ini?');">
              Delete
            </a>
        </td>
        <td>
            <button name="update" type="submit">Simpan</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
</body></html>
