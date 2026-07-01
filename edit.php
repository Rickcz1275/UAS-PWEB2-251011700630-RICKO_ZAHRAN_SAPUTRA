<?php
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Ambil parameter ID barang dari URL string
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = $_GET['id'];

// Mengambil data barang yang lama untuk ditampilkan di form
$query_ambil = mysqli_query($koneksi, "SELECT * FROM barang WHERE id_barang = '$id'");
$data = mysqli_fetch_assoc($query_ambil);

if (mysqli_num_rows($query_ambil) < 1) {
    die("Data barang tidak ditemukan.");
}

if (isset($_POST['update'])) {
    $kode_barang = mysqli_real_escape_string($koneksi, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $kategori    = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $harga       = intval($_POST['harga']);
    $stok        = intval($_POST['stok']);
    
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_name    = $_FILES['gambar']['tmp_name'];
    
    // Cek apakah user mengunggah gambar baru
    if (!empty($nama_gambar)) {
        $ekstensi = pathinfo($nama_gambar, PATHINFO_EXTENSION);
        $gambar_baru = time() . '_' . rand(100, 999) . '.' . $ekstensi;
        
        move_uploaded_file($tmp_name, "uploads/" . $gambar_baru);
        
        // Hapus file gambar lama dari penyimpanan lokal agar tidak menumpuk
        if (!empty($data['gambar']) && file_exists("uploads/" . $data['gambar'])) {
            unlink("uploads/" . $data['gambar']);
        }
    } else {
        // Jika tidak mengganti gambar, gunakan nama file gambar lama
        $gambar_baru = $data['gambar'];
    }

    $query_update = "UPDATE barang SET 
                        kode_barang = '$kode_barang', 
                        nama_barang = '$nama_barang', 
                        kategori = '$kategori', 
                        harga = '$harga', 
                        stok = '$stok', 
                        gambar = '$gambar_baru' 
                     WHERE id_barang = '$id'";
    
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Data Barang Berhasil Diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm p-4 bg-white rounded">
        <h3 class="text-warning text-center mb-4">Edit Data Barang</h3>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" value="<?= $data['kode_barang']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" value="<?= $data['nama_barang']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori Barang Antik</label>
                <select name="kategori" class="form-select" required>
                    <option value="Furnitur Klasik" <?= ($data['kategori'] == 'Furnitur Klasik') ? 'selected' : ''; ?>>Furnitur Klasik</option>
                    <option value="Koleksi & Pajangan" <?= ($data['kategori'] == 'Koleksi & Pajangan') ? 'selected' : ''; ?>>Koleksi & Pajangan</option>
                    <option value="Uang & Dokumen Lama" <?= ($data['kategori'] == 'Uang & Dokumen Lama') ? 'selected' : ''; ?>>Uang & Dokumen Lama</option>
                    <option value="Keramik & Seni" <?= ($data['kategori'] == 'Keramik & Seni') ? 'selected' : ''; ?>>Keramik & Seni</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?= $data['harga']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?= $data['stok']; ?>" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Ganti Gambar Barang (Opsional)</label>
                <input type="file" name="gambar" class="form-control" accept="image/*">
                <?php if (!empty($data['gambar'])): ?>
                    <div class="mt-2">
                        <span class="text-muted d-block small mb-1">Gambar saat ini:</span>
                        <img src="uploads/<?= $data['gambar']; ?>" class="img-thumbnail" style="max-height: 80px;">
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary px-4">Kembali</a>
                <button type="submit" name="update" class="btn btn-warning px-4 text-white">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>