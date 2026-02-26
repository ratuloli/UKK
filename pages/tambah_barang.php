<?php
session_start();
require_once '../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Barang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
body { background:#f5f7fb; }
.sidebar { min-height:100vh; background:#0d6efd; }
.sidebar a { color:#fff; text-decoration:none; }
.card { border-radius:1rem; box-shadow:0 8px 24px rgba(0,0,0,.06); }
</style>
</head>

<body>
<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<aside class="col-md-2 sidebar p-4">
    <h4 class="text-white mb-4">MAKN ENDE</h4>
    <ul class="nav flex-column gap-2">
        <li><a class="nav-link text-white" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
        <li><a class="nav-link text-white fw-bold" href="data_barang.php"><i class="bi bi-box"></i> Data Barang</a></li>
        <li><a class="nav-link text-white" href="transaksi.php"><i class="bi bi-arrow-left-right"></i> Transaksi</a></li>
        <li><a class="nav-link text-white" href="riwayat_transaksi.php"><i class="bi bi-clock-history"></i> Riwayat</a></li>
        <li><a class="nav-link text-white" href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</aside>

<!-- KONTEN -->
<main class="col-md-10 p-4">
<div class="card p-4">

<h4 class="mb-4"><i class="bi bi-plus-circle"></i> Tambah Barang</h4>

<form action="proses_barang.php" method="POST">

    <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" min="0" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga Satuan</label>
        <input type="number" name="harga_satuan" class="form-control" min="0" required>
    </div>

    <button type="submit" name="tambah" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan
    </button>

    <a href="data_barang.php" class="btn btn-secondary">
        Batal
    </a>

</form>

</div>
</main>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
