<?php
require 'koneksi.php';
tamu_saja();

$galat = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $ulang    = $_POST['ulang'] ?? '';

    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        $galat = 'Username 3-50 karakter: huruf, angka, atau underscore.';
    } elseif (strlen($password) < 6) {
        $galat = 'Password minimal 6 karakter.';
    } elseif ($password !== $ulang) {
        $galat = 'Konfirmasi password tidak sama.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $q = $db->prepare('INSERT INTO users (username, password) VALUES (?,?)');
            $q->bind_param('ss', $username, $hash);
            $q->execute();
            masuk($db->insert_id, $username);
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            if ($ex->getCode() === 1062) $galat = 'Username sudah dipakai.';
            else throw $ex;
        }
    }
}

kepala('Daftar');
?>
<div class="kotak">
  <h1>Daftar</h1>
  <?php if ($galat): ?><div class="galat"><?= e($galat) ?></div><?php endif; ?>
  <form method="post" action="register.php">
    <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
    <input name="username" placeholder="Username" maxlength="50" required value="<?= e($username) ?>">
    <input name="password" type="password" placeholder="Password (min. 6 karakter)" required>
    <input name="ulang" type="password" placeholder="Ulangi password" required>
    <button>Daftar</button>
  </form>
  <p>Sudah punya akun? <a href="login.php">Masuk</a></p>
</div>
</body>
</html>