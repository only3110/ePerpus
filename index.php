<?php
// index.php
require_once 'config.php';

$q = $_GET['q'] ?? '';
$qparam = '%' . $q . '%';

$stmt = $pdo->prepare("SELECT * FROM books WHERE title LIKE :q OR authors LIKE :q OR isbn LIKE :q ORDER BY title ASC");
$stmt->execute([':q' => $qparam]);
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

$user = current_user();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Perpustakaan Digital</title>
  <link rel="stylesheet" href="/assets/css/styles.css">
</head>
<body>
  <div class="container">
    <header>
      <h1>Perpustakaan Digital</h1>
      <nav>
        <form method="get" class="search">
          <input name="q" placeholder="Cari judul, penulis, ISBN..." value="<?=htmlspecialchars($q)?>">
          <button type="submit">Cari</button>
        </form>
        <div class="links">
          <?php if($user): ?>
            Halo, <?=htmlspecialchars($user['name'])?> |
            <a href="/my_loans.php">Pinjaman Saya</a> |
            <?php if(is_admin()): ?><a href="/admin/index.php">Admin</a> |<?php endif; ?>
            <a href="/logout.php">Logout</a>
          <?php else: ?>
            <a href="login.php">Login</a> | <a href="register.php">Register</a>
          <?php endif; ?>
        </div>
      </nav>
    </header>

    <main>
      <?php if(!$books): ?>
        <p>Tidak ada buku ditemukan. Jika belum ada, admin dapat menambahkan buku (berdasarkan ISBN via Open Library)</p>
      <?php else: ?>
        <div class="book-grid">
        <?php foreach($books as $b): ?>
          <div class="book-card">
            <?php if($b['cover_url']): ?>
              <img src="<?=htmlspecialchars($b['cover_url'])?>" alt="cover">
            <?php else: ?>
              <div class="no-cover">No cover</div>
            <?php endif; ?>
            <h3><?=htmlspecialchars($b['title'])?></h3>
            <p class="meta"><?=htmlspecialchars($b['authors'])?></p>
            <p>Stok tersedia: <?=intval($b['copies_available'])?> / <?=intval($b['copies_total'])?></p>
            <p><a href="book.php?id=<?=intval($b['id'])?>">Detail</a></p>
          </div>
        <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>
  </div>
</body>
</html>
