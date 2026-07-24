<?php
session_start();
include 'koneksi.php';

// Jika tombol login ditekan
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Query cek user dengan enkripsi MD5 sesuai database kamu
    $query  = "SELECT * FROM users WHERE username='$username' AND password=MD5('$password')";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Set session login
        $_SESSION['login'] = true;
        $_SESSION['username'] = $row['username'];
        $_SESSION['nama_admin'] = $row['nama_lengkap'];

        // Alihkan ke halaman utama data alumni
        header("Location: index.php");
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SI Alumni SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* MENGGUNAKAN FILE FOTO KAMU */
            /* Ditambahkan lapisan gelap transparan (linear-gradient) agar form login lebih kontras dan mudah dibaca */
            background-image: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.55)), 
                              url('bg.jpg');
            
            /* Pengaturan wajib agar gambar memenuhi layar laptop dan tidak pecah */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
        }

        /* Desain kotak login transparan modern (Glassmorphism) */
        .login-card {
            background: rgba(166, 194, 206, 0.88);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="card shadow border-0 login-card" style="width: 100%; max-width: 400px;">
    <div class="card-body p-4">
        <h3 class="text-center fw-bold text-primary mb-2">SI-ALUMNI</h3>
        <p class="text-center text-muted small mb-4">Silakan masuk untuk mengelola data</p>

        <?php if (isset($error)) : ?>
            <div class="alert alert-danger text-center py-2 small" role="alert">
                Username atau password salah!
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 fw-bold py-2 mt-2" style="border-radius: 8px;">
                Masuk Sekarang
            </button>
        </form>
        
        <div class="text-center mt-4">
            <a href="landing.php" class="text-decoration-none small text-secondary">← Kembali ke Beranda</a>
        </div>
    </div>
</div>

</body>
</html>