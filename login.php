<?php
include 'koneksi.php';

// Jika sudah login, langsung lempar ke index.php
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        if ($password === $row['password']) {
            $_SESSION['username'] = $row['username'];
            $_SESSION['nama_lengkap'] = $row['nama_lengkap'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username (NIM) tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Galeri Antik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .login-card { max-width: 400px; margin-top: 120px; border-radius: 10px; }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="card login-card shadow p-4 bg-white w-100">
        <h3 class="text-center text-dark mb-2">Galeri Antik</h3>
        <p class="text-center text-muted small mb-4">Silakan masuk menggunakan NIM Anda</p>
        
        <?php if (!empty($error)) : ?>
            <div class="alert alert-danger py-2 text-center small" role="alert">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label small">Username (NIM)</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan NIM" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label class="form-label small">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
            </div>
            <button type="submit" name="login" class="btn btn-dark w-100 mt-2">Masuk Sistem</button>
        </form>
    </div>
</div>

</body>
</html>