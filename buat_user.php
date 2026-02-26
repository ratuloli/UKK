<?php
include 'koneksi.php';

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);

mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$username', '$password')");

echo "User admin berhasil dibuat";