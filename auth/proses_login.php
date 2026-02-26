<?php
session_start();
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' LIMIT 1");

    if (!$query) {
        die("Query error: " . mysqli_error($conn));
    }

    $data = mysqli_fetch_assoc($query);

    if ($data && password_verify($password, $data['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id']; 
        $_SESSION['username'] = $data['username'];

        header("Location: ../pages/dashboard.php");
        exit;

    } else {

        $_SESSION['error'] = "Username atau Password salah!";
        header("Location: login.php");
        exit;
    }
}