<?php
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Fitur Hapus Data
if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    $cari_gambar = mysqli_query($koneksi, "SELECT gambar FROM barang WHERE id_barang = '$id_hapus'");
    $data_gambar = mysqli_fetch_assoc($cari_gambar);
    if (!empty($data_gambar['gambar']) && file_exists("uploads/" . $data_gambar['gambar'])) {
        unlink("uploads/" . $data_gambar['gambar']);
    }
    mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang = '$id_hapus'");
    echo "<script>alert('Data barang antik berhasil dihapus!'); window.location='index.php';</script>";
}

$query_barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id_barang DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Antik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background-color: #212529; color: #fff; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 12px 20px; }
        .sidebar a:hover, .sidebar a.active { background-color: #343a40; color: #fff; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark py-2 px-3">
    <span class="navbar-brand mb-0 h1 text-white">Sistem Informasi Galeri Antik</span>
    <span class="text-white small">Wellcome Back,<strong>Ricko Zahran Saputra</strong></span>
</nav>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 px-0 sidebar">
            <a href="index.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="tambah.php"><i class="bi bi-plus-circle me-2"></i> Tambah Data</a>
            <a href="report.php" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Cetak Report</a>
            <a href="logout.php" onclick="return confirm('Log out dari sistem?')" class="text-danger mt-5"><i class="bi bi-box-arrow-right me-2"></i> Keluar</a>
        </div>

        <div class="col-md-10 p-4">
            <h3 class="mb-4">Daftar Inventaris Barang Antik</h3>
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <a href="tambah.php" class="btn btn-success btn-sm"><i class="bi bi-plus-lg"></i> Tambah Koleksi Baru</a>
                    <a href="report.php" target="_blank" class="btn btn-primary btn-sm ms-2"><i class="bi bi-file-earmark-pdf"></i> Cetak PDF</a>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Harga Estimasi</th>
                                <th>Stok</th>
                                <th>Foto Koleksi</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($query_barang)) : ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong><?= $row['kode_barang']; ?></strong></td>
                                <td><?= $row['nama_barang']; ?></td>
                                <td><span class="badge bg-secondary"><?= $row['kategori']; ?></span></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?= $row['stok']; ?> unit</td>
                                <td>
                                    <?php if(!empty($row['gambar'])): ?>
                                        <img src="uploads/<?= $row['gambar']; ?>" class="img-thumbnail" style="max-height: 50px;">
                                    <?php else: ?>
                                        <span class="text-muted small">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <a href="edit.php?id=<?= $row['id_barang']; ?>" class="btn btn-warning btn-sm text-white">Edit</a>
                                    <a href="index.php?hapus=<?= $row['id_barang']; ?>" onclick="return confirm('Hapus barang kuno ini?')" class="btn btn-danger btn-sm">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; if(mysqli_num_rows($query_barang) == 0): ?>
                                <tr><td colspan="8" class="text-center py-3 text-muted">Belum ada koleksi barang antik.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>