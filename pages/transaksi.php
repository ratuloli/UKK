<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}


// ==========================
// AMBIL DATA BARANG
// ==========================
$barang = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");

// ==========================
// SIMPAN TRANSAKSI
// ==========================
if (isset($_POST['simpan_transaksi'])) {

    $id_barang = $_POST['id_barang'];
    $jenis     = $_POST['jenis'];
    $jumlah    = (int) $_POST['jumlah'];

    if ($jumlah <= 0) {
        $error = "Jumlah harus lebih dari 0!";
    } else {

        // 🔥 PERBAIKAN: pakai id_barang
        $q = mysqli_query($conn, "
            SELECT stok, harga_satuan 
            FROM barang 
            WHERE id_barang='$id_barang'
        ");
        $data = mysqli_fetch_assoc($q);

        if (!$data) {
            $error = "Barang tidak ditemukan!";
        } else {

            $stok  = (int) $data['stok'];
            $harga = (int) $data['harga_satuan'];

            if ($jenis == 'keluar' && $jumlah > $stok) {
                $error = "Stok tidak mencukupi!";
            } else {

                $stok_baru   = ($jenis == 'masuk') ? $stok + $jumlah : $stok - $jumlah;
                $total_harga = $jumlah * $harga;

                // simpan transaksi
                $simpan = mysqli_query($conn, "
                    INSERT INTO transaksi 
                    (id_barang, jenis, jumlah, total_harga, tanggal)
                    VALUES 
                    ('$id_barang', '$jenis', '$jumlah', '$total_harga', NOW())
                ");

                if (!$simpan) {
                    die("Error transaksi: " . mysqli_error($conn));
                }

                // 🔥 PERBAIKAN: update stok pakai id_barang
                mysqli_query($conn, "
                    UPDATE barang 
                    SET stok='$stok_baru' 
                    WHERE id_barang='$id_barang'
                ");

                $success = "Transaksi berhasil disimpan";
            }
        }
    }
}

// ==========================
// SIMPAN BARANG BARU (MODAL)
// ==========================
if (isset($_POST['simpan_barang'])) {

    $nama  = $_POST['nama_barang'];
    $stok  = (int) $_POST['stok'];
    $harga = (int) $_POST['harga_satuan'];

    mysqli_query($conn, "
        INSERT INTO barang (nama_barang, stok, harga_satuan)
        VALUES ('$nama', '$stok', '$harga')
    ");

    header("Location: transaksi.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Transaksi Barang</title>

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
        <li><a class="nav-link text-white" href="data_barang.php"><i class="bi bi-box"></i> Data Barang</a></li>
        <li><a class="nav-link text-white fw-bold" href="transaksi.php"><i class="bi bi-arrow-left-right"></i> Transaksi</a></li>
        <li><a class="nav-link text-white" href="riwayat_transaksi.php"><i class="bi bi-clock-history"></i> Riwayat</a></li>
        <li><a class="nav-link text-white" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</aside>

<!-- KONTEN -->
<main class="col-md-10 p-4">
<div class="card p-4">

<div class="d-flex justify-content-between mb-3">
    <h4>Transaksi Barang</h4>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalBarang">
        <i class="bi bi-plus-circle"></i> Tambah Barang
    </button>
</div>

<?php if (isset($error)) { ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php } ?>

<?php if (isset($success)) { ?>
<div class="alert alert-success"><?= $success ?></div>
<?php } ?>

<form method="POST">
    <div class="mb-3">
        <label>Barang</label>
        <select name="id_barang" class="form-control" required>
            <option value="">-- Pilih Barang --</option>
            <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
                <!-- 🔥 PERBAIKAN: value id_barang -->
                <option value="<?= $b['id_barang']; ?>">
                    <?= $b['nama_barang']; ?> | Stok: <?= $b['stok']; ?> | Rp <?= number_format($b['harga_satuan']); ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Jenis</label>
        <select name="jenis" class="form-control">
            <option value="masuk">Barang Masuk</option>
            <option value="keluar">Barang Keluar</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Jumlah</label>
        <input type="number" name="jumlah" class="form-control" min="1" required>
    </div>

    <button name="simpan_transaksi" class="btn btn-primary">
        <i class="bi bi-save"></i> Simpan
    </button>
</form>

</div>
</main>
</div>
</div>

<!-- MODAL TAMBAH BARANG -->
<div class="modal fade" id="modalBarang">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">

<div class="modal-header">
    <h5>Tambah Barang Baru</h5>
</div>

<div class="modal-body">
    <div class="mb-3">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Stok Awal</label>
        <input type="number" name="stok" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Harga Satuan</label>
        <input type="number" name="harga_satuan" class="form-control" required>
    </div>
</div>

<div class="modal-footer">
    <button name="simpan_barang" class="btn btn-success">Simpan</button>
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
</div>

</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
