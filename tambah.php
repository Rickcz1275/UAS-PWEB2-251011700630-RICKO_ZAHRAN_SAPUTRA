<?php
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $kode_barang = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $harga       = intval($_POST['harga']);
    $stok        = intval($_POST['stok']);
    
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_name    = $_FILES['gambar']['tmp_name'];
    
    if (!empty($nama_gambar)) {
        $ekstensi = pathinfo($nama_gambar, PATHINFO_EXTENSION);
        $gambar_baru = time() . '_' . rand(100, 999) . '.' . $ekstensi;
        move_uploaded_file($tmp_name, "uploads/" . $gambar_baru);
    } else {
        $gambar_baru = "";
    }

    $query = "INSERT INTO barang (kode_barang, nama_barang, kategori, harga, stok, gambar) 
              VALUES ('$kode_barang', '$nama_barang', '$kategori', '$harga', '$stok', '$gambar_baru')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Koleksi Barang Antik Berhasil Ditambah!'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang Antik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow p-4 bg-white rounded">
        <h4 class="text-center text-dark mb-4">Tambah Koleksi Barang Antik</h4>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" placeholder="Contoh: ANTK-001" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Barang Antik</label>
                <input type="text" name="nama_barang" class="form-control" placeholder="Nama barang lama" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Furnitur Klasik">Furnitur Klasik</option>
                    <option value="Koleksi & Pajangan">Koleksi & Pajangan</option>
                    <option value="Uang & Dokumen Lama">Uang & Dokumen Lama</option>
                    <option value="Keramik & Seni">Keramik & Seni</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga Estimasi (Rp)</label>
                    <input type="number" name="harga" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok Koleksi</label>
                    <input type="number" name="stok" class="form-control" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Foto Barang Antik</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
            </div>
            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary">Kembali</a>
                <button type="submit" name="simpan" class="btn btn-dark">Simpan Koleksi</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>