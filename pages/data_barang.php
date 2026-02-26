<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../pages/data_barang.php");
    exit;
}

// Ambil data barang
$query = mysqli_query($conn, "SELECT * FROM barang ORDER BY id_barang ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Barang</title>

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

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4><i class="bi bi-box-seam"></i> Data Barang</h4>
</div>

<!-- NOTIFIKASI SUCCESS -->
<?php if (isset($_SESSION['success'])) : ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_SESSION['success']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php unset($_SESSION['success']); endif; ?>

<!-- NOTIFIKASI ERROR -->
<?php if (isset($_SESSION['error'])) : ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= $_SESSION['error']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php unset($_SESSION['error']); endif; ?>

<div class="table-responsive">
<table class="table table-hover align-middle">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Nama Barang</th>
    <th>Stok</th>
    <th>Harga Satuan</th>
    <th>Total Harga</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php
$no = 1;

if ($query && mysqli_num_rows($query) > 0) :
    while ($row = mysqli_fetch_assoc($query)) :

        $total_harga = $row['stok'] * $row['harga_satuan'];
?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
    <td><?= $row['stok']; ?></td>
    <td>Rp <?= number_format($row['harga_satuan'], 0, ',', '.'); ?></td>
    <td>Rp <?= number_format($total_harga, 0, ',', '.'); ?></td>
    <td>
        <a href="edit_barang.php?id=<?= $row['id_barang']; ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil"></i>
        </a>

        <a href="hapus_barang.php?id=<?= $row['id_barang']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin menghapus barang ini?')">
            <i class="bi bi-trash"></i>
        </a>
    </td>
</tr>

<?php
    endwhile;
else :
?>
<tr>
    <td colspan="6" class="text-center">Data barang kosong</td>
</tr>
<?php endif; ?>

</tbody>
</table>
</div>

</div>
</main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>