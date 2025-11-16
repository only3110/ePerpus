<?php
// register.php
require_once 'config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    if (!$username || !$password || !$name) $error = "Lengkapi semua field.";
    else {
        // check exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :u LIMIT 1");
        $stmt->execute([':u'=>$username]);
        if ($stmt->fetch()) $error = "Username sudah digunakan.";
        else {
            $stmt = $pdo->prepare("INSERT INTO users (username, password, name) VALUES (:u, :p, :n)");
            $stmt->execute([':u'=>$username, ':p'=>password_hash($password, PASSWORD_DEFAULT), ':n'=>$name]);
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html><head>
  <meta charset="utf-8"><title>Register</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head><body>
  <div class="container">
    <h1>Register</h1>
    <?php if($error): ?><div class="alert"><?=htmlspecialchars($error)?></div><?php endif; ?>
    <form method="post">
      <label>Nama<br><input name="name" required></label><br>
      <label>Username<br><input name="username" required></label><br>
      <label>Password<br><input type="password" name="password" required></label><br>
      <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login</a></p>
  </div>
</body></html>
