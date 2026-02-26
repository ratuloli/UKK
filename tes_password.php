<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM users WHERE username='admin'");
$data = mysqli_fetch_assoc($query);

var_dump($data['password']);
echo "<br>";

var_dump(password_verify("admin123", $data['password']));
