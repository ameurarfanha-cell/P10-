<?php
require 'koneksi.php';
tamu_saja();

$galat = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $q = $db->prepare('SELECT id, username, password FROM users WHERE username=?');
    $q->bind_param('s', $username);
    $q->execute();
    $user = $q->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        masuk($user['id'], $user['username']);
        header('Location: index.php');
        exit;
    }
    $galat = 'Username atau password salah.';
}

kepala('Masuk');
?>
<div class="kotak">
  <h1>Masuk</h1>
  <?php if ($galat): ?><div class="galat"><?= e($galat) ?></div><?php endif; ?>
  <form method="post" action="login.php">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <input name="username" placeholder="Username" maxlength="50" required value="<?= e($username) ?>">
    <input name="password" type="password" placeholder="Password" required>
    <button>Masuk</button>
  </form>
  <p>Belum punya akun? <a href="register.php">Daftar</a></p>
</div>
</body>
</html>