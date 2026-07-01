<?php
include 'koneksi.php';

// Proteksi halaman report dari user luar
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil semua data barang antik untuk dicetak
$query_barang = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY kode_barang ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Barang Antik Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', Times, serif; padding: 40px; background-color: #fff; }
        .header-laporan { text-align: center; margin-bottom: 30px; border-bottom: 4px double #000; padding-bottom: 10px; }
        .table img { max-height: 50px; object-fit: cover; }
        /* Hilangkan tombol cetak saat dokumen diubah menjadi PDF */
        @media print {
            .btn-cetak { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-end mb-3 btn-cetak">
        <button onclick="window.print()" class="btn btn-dark"><i class="bi bi-printer"></i> Simpan Ke Format PDF</button>
    </div>

    <div class="header-laporan">
        <h2 class="mb-1">Ricko Zahran saputra</h2>
        <h5 class="text-muted mb-2">Laporan Data Inventaris Aplikasi Web Penjualan</h5>
        <p class="mb-0 small">Tanggal Cetak: <?= date('d F Y'); ?> | Operator Sistem: <strong><?= $_SESSION['nama_lengkap']; ?> (NIM: <?= $_SESSION['username']; ?>)</strong></p>
    </div>

    <table class="table table-bordered align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Kode Koleksi</th>
                <th style="width: 30%;">Nama Barang Antik</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 15%;">Harga Estimasi</th>
                <th style="width: 10%;">Stok</th>
                <th style="width: 10%;">Foto</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            if (mysqli_num_rows($query_barang) > 0) :
                while ($row = mysqli_fetch_assoc($query_barang)) : 
            ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><strong><?= $row['kode_barang']; ?></strong></td>
                <td><?= $row['nama_barang']; ?></td>
                <td><?= $row['kategori']; ?></td>
                <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td class="text-center"><?= $row['stok']; ?> unit</td>
                <td class="text-center">
                    <?php if (!empty($row['gambar']) && file_exists("uploads/" . $row['gambar'])) : ?>
                        <img src="uploads/<?= $row['gambar']; ?>" class="img-fluid rounded">
                    <?php else : ?>
                        <span class="text-muted small">-</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php 
                endwhile;
            else : 
            ?>
            <tr>
                <td colspan="7" class="text-center py-3 text-muted">Belum ada data barang antik di dalam database.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="row mt-5">
        <div class="col-8"></div>
        <div class="col-4 text-center">
            <p>Mengetahui,</p>
            <br><br><br>
            <p class="mb-0"><strong>Ricko Zahran Saputra</strong></p>
            <small class="text-muted">NIM. <?= $_SESSION['username']; ?></small>
        </div>
    </div>
</div>

</body>
</html>