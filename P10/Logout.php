<?php
require 'koneksi.php';

// Logout hanya lewat POST + token agar tidak bisa dipicu dari link/gambar pihak lain
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_token();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
header('Location: login.php');
exit;