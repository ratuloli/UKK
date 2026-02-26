<?php
session_start();
require_once '../config/koneksi.php';

/* ===============================
   TAMBAH BARANG
=================================*/
if (isset($_POST['tambah'])) {

    $nama  = $_POST['nama_barang'];
    $stok  = (int) $_POST['stok'];
    $harga = (int) $_POST['harga_satuan'];

    mysqli_query($conn, "
        INSERT INTO barang (nama_barang, stok, harga_satuan)
        VALUES ('$nama', '$stok', '$harga')
    ");

    $_SESSION['success'] = "Barang berhasil ditambahkan!";
    header("Location: data_barang.php");
    exit;
}


/* ===============================
   UPDATE BARANG
=================================*/
if (isset($_POST['update'])) {

    $id    = $_POST['id_barang'];
    $nama  = $_POST['nama_barang'];
    $stok  = (int) $_POST['stok'];
    $harga = (int) $_POST['harga_satuan'];

    mysqli_query($conn, "
        UPDATE barang SET
            nama_barang = '$nama',
            stok = '$stok',
            harga_satuan = '$harga'
        WHERE id_barang = '$id'
    ");

    $_SESSION['success'] = "Barang berhasil diupdate!";
    header("Location: data_barang.php");
    exit;
}