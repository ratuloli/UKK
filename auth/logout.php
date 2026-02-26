<?php
session_start();

// Cek jika belum login, langsung ke login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Hapus semua session
session_unset();
session_destroy();

// Redirect ke login
header("Location: login.php");
exit;
?>