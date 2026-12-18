<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Koneksi (pengaturan bawaan XAMPP), database dan tabel dibuat otomatis
$db = new mysqli('localhost', 'root', '');
$db->query('CREATE DATABASE IF NOT EXISTS perpustakaan');
$db->select_db('perpustakaan');
$db->set_charset('utf8mb4');
$db->query('CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    edisi VARCHAR(40) NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0
)');
$db->query('CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)');

$_SESSION['token'] ??= bin2hex(random_bytes(16));

function e($teks) { return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8'); }

// Wajib login untuk halaman yang memanggil fungsi ini
function wajib_login() {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Sudah login? Jangan tampilkan halaman login/register lagi
function tamu_saja() {
    if (!empty($_SESSION['user_id'])) {
        header('Location: index.php');
        exit;
    }
}

function cek_token() {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) die('Permintaan tidak valid.');
}

// Simpan sesi login (ID sesi diganti untuk mencegah session fixation)
function masuk($id, $username) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $id;
    $_SESSION['username'] = $username;
}

// Kepala HTML untuk halaman login & register
function kepala($judul) { ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?></title>
<style>
  body{font-family:Georgia,serif;max-width:400px;margin:auto;padding:16px;background:#eef1ec;color:#17302b}
  input,button{padding:8px;margin:4px 0;font:inherit}
  input:not([type=hidden]){width:100%;box-sizing:border-box}
  .kotak{background:#fff;padding:16px;margin-top:24px;border-left:8px solid #1f5c4d}
  .galat{background:#fde8e8;color:#8a1c1c;padding:8px;margin:8px 0}
</style>
</head>
<body>
<?php }