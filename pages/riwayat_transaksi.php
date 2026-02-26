<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}


// ambil riwayat transaksi + nama barang
$query = mysqli_query($conn, "
    SELECT t.*, b.nama_barang
    FROM transaksi t
    JOIN barang b ON t.id_barang = b.id_barang
    ORDER BY t.tanggal DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Transaksi</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- DataTables -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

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

<!-- SIDEBAR (SAMA DENGAN transaksi.php) -->
<aside class="col-md-2 sidebar p-4">
    <h4 class="text-white mb-4">MAKN ENDE</h4>
    <ul class="nav flex-column gap-2">
        <li>
            <a class="nav-link text-white" href="dashboard.php">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li>
            <a class="nav-link text-white" href="data_barang.php">
                <i class="bi bi-box"></i> Data Barang
            </a>
        </li>
        <li>
            <a class="nav-link text-white" href="transaksi.php">
                <i class="bi bi-arrow-left-right"></i> Transaksi
            </a>
        </li>
        <li>
            <a class="nav-link text-white fw-bold" href="riwayat_transaksi.php">
                <i class="bi bi-clock-history"></i> Riwayat
            </a>
        </li>
        <li>
            <a class="nav-link text-white" href="logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </li>
    </ul>
</aside>

<!-- KONTEN -->
<main class="col-md-10 p-4">

<h4 class="mb-4">Riwayat Barang Masuk & Keluar</h4>

<div class="card p-4">
    <table id="datatable" class="table table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while($d=mysqli_fetch_assoc($query)){ ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $d['nama_barang'] ?></td>
                <td class="text-center">
                    <?php if($d['jenis']=='masuk'){ ?>
                        <span class="badge bg-success">
                            <i class="bi bi-box-arrow-in-down"></i> Masuk
                        </span>
                    <?php } else { ?>
                        <span class="badge bg-danger">
                            <i class="bi bi-box-arrow-up"></i> Keluar
                        </span>
                    <?php } ?>
                </td>
                <td><?= $d['jumlah'] ?></td>
                <td>Rp <?= number_format($d['total_harga']) ?></td>
                <td><?= date('d-m-Y H:i', strtotime($d['tanggal'])) ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</main>
</div>
</div>

<script>
$(document).ready(function () {
    $('#datatable').DataTable({
        pageLength: 10,
        language: {
            search: "Cari:",
            lengthMenu: "_MENU_ data per halaman",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: {
                next: "›",
                previous: "‹"
            }
        }
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>