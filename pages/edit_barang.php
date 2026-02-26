<?php
require_once '../config/koneksi.php';

// ambil id dari URL
$id_barang = $_GET['id'] ?? null;

if (!$id_barang) {
    die("ID tidak ditemukan!");
}

// ambil data barang
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id_barang'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data barang tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Barang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-5">
<div class="card shadow">
<div class="card-header bg-primary text-white">
    <h5>Edit Barang</h5>
</div>

<div class="card-body">
<form action="proses_barang.php" method="POST">

    <input type="hidden" name="id_barang" value="<?= $data['id_barang']; ?>">

    <div class="mb-3">
        <label>Nama Barang</label>
        <input type="text" name="nama_barang" class="form-control"
               value="<?= htmlspecialchars($data['nama_barang']); ?>" required>
    </div>

    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control"
               value="<?= $data['stok']; ?>" required>
    </div>

    <div class="mb-3">
        <label>Harga Satuan</label>
        <input type="number" name="harga_satuan" class="form-control"
               value="<?= $data['harga_satuan']; ?>" required>
    </div>

    <button type="submit" name="update" class="btn btn-success">
        Update
    </button>

    <a href="data_barang.php" class="btn btn-secondary">
        Batal
    </a>

</form>
</div>
</div>
</div>
</body>
</html>