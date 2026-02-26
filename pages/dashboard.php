<?php

session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}


// =======================
// DATA DASHBOARD
// =======================

// total barang
$q_barang = mysqli_query($conn, "SELECT COUNT(*) total FROM barang");
$total_barang = mysqli_fetch_assoc($q_barang)['total'];

// total stok
$q_stok = mysqli_query($conn, "SELECT SUM(stok) total FROM barang");
$total_stok = mysqli_fetch_assoc($q_stok)['total'] ?? 0;

// barang masuk
$q_masuk = mysqli_query($conn, "SELECT SUM(jumlah) total FROM transaksi WHERE jenis='masuk'");
$barang_masuk = mysqli_fetch_assoc($q_masuk)['total'] ?? 0;

// barang keluar
$q_keluar = mysqli_query($conn, "SELECT SUM(jumlah) total FROM transaksi WHERE jenis='keluar'");
$barang_keluar = mysqli_fetch_assoc($q_keluar)['total'] ?? 0;

// =======================
// DATA DATATABLE
// =======================
$data_tabel = mysqli_query($conn, "
    SELECT 
        b.nama_barang,
        b.stok,
        b.harga_satuan,
        IFNULL(SUM(CASE WHEN t.jenis='masuk' THEN t.jumlah END),0) AS masuk,
        IFNULL(SUM(CASE WHEN t.jenis='keluar' THEN t.jumlah END),0) AS keluar
    FROM barang b
    LEFT JOIN transaksi t ON b.id_barang=t.id_barang
    GROUP BY b.id_barang
    ORDER BY b.nama_barang ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Inventaris</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<!-- DataTables -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
        <li>
            <a class="nav-link text-white fw-bold" href="dashboard.php">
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
            <a class="nav-link text-white" href="riwayat_transaksi.php">
                <i class="bi bi-clock-history"></i> Riwayat
            </a>
        </li>
       <li>
    <a class="nav-link text-white" href="../auth/logout.php">
        <i class="bi bi-box-arrow-right"></i> Logout
    </a>
</li>
    </ul>
</aside>

<!-- KONTEN -->
<main class="col-md-10 p-4">

<h3 class="mb-4">Dashboard Inventaris Barang</h3>

<!-- CARD -->
<div class="row g-4 mb-4">

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6>Total Barang</h6>
                    <h3><?= $total_barang ?></h3>
                </div>
                <i class="bi bi-box-seam fs-1"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6>Total Stok</h6>
                    <h3><?= $total_stok ?></h3>
                </div>
                <i class="bi bi-archive fs-1"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6>Barang Masuk</h6>
                    <h3><?= $barang_masuk ?></h3>
                </div>
                <i class="bi bi-arrow-down-circle fs-1"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body d-flex justify-content-between">
                <div>
                    <h6>Barang Keluar</h6>
                    <h3><?= $barang_keluar ?></h3>
                </div>
                <i class="bi bi-arrow-up-circle fs-1"></i>
            </div>
        </div>
    </div>

</div>

<!-- GRAFIK -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card p-3">
            <h6><i class="bi bi-graph-up"></i> Grafik Transaksi</h6>
            <canvas id="chartLine"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6><i class="bi bi-bar-chart"></i> Statistik Barang</h6>
            <canvas id="chartBar"></canvas>
        </div>
    </div>
</div>

<!-- DATATABLE -->
<div class="card shadow">
    <div class="card-header">
        <i class="bi bi-table"></i> Data Barang
    </div>
    <div class="card-body">
        <table id="datatable" class="table table-striped table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Stok</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Harga Satuan</th>
                </tr>
            </thead>
            <tbody>
                <?php $no=1; while($d=mysqli_fetch_assoc($data_tabel)){ ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nama_barang'] ?></td>
                    <td><?= $d['stok'] ?></td>
                    <td><?= $d['masuk'] ?></td>
                    <td><?= $d['keluar'] ?></td>
                    <td>Rp <?= number_format($d['harga_satuan']) ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</main>
</div>
</div>

<!-- SCRIPT -->
<script>
new Chart(document.getElementById('chartLine'), {
    type: 'line',
    data: {
        labels: ['Masuk','Keluar'],
        datasets: [{
            data: [<?= $barang_masuk ?>, <?= $barang_keluar ?>],
            borderColor: 'blue',
            fill: false
        }]
    }
});

new Chart(document.getElementById('chartBar'), {
    type: 'bar',
    data: {
        labels: ['Total Barang','Total Stok'],
        datasets: [{
            data: [<?= $total_barang ?>, <?= $total_stok ?>],
            backgroundColor: ['blue','orange']
        }]
    }
});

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