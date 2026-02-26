<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: data_barang.php");
    exit;
}

$id_barang = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM barang WHERE id_barang = ?");
$stmt->bind_param("i", $id_barang);

if ($stmt->execute()) {
    $_SESSION['success'] = "🗑️ Barang berhasil dihapus";
} else {
    $_SESSION['error'] = "❌ Gagal menghapus barang";
}

$stmt->close();

header("Location: data_barang.php");
exit;