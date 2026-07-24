<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nisn       = $_POST['nisn'];
    $nama       = $_POST['nama'];
    $angkatan   = $_POST['angkatan'];
    $email      = $_POST['email'];
    $no_hp      = $_POST['no_hp'];
    $pekerjaan  = $_POST['pekerjaan_sekarang'];
    $alamat     = $_POST['alamat'];

    $query = "INSERT INTO alumni (nisn, nama, angkatan, email, no_hp, pekerjaan_sekarang, alamat) 
              VALUES ('$nisn', '$nama', '$angkatan', '$email', '$no_hp', '$pekerjaan', '$alamat')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
    } else {
        echo "<script>alert('Gagal menambah data: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Alumni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">Tambah Data Alumni</h4>
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">NISN</label>
                    <input type="text" name="nisn" class="form-width form-control" required maxlength="10">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Angkatan (Tahun Lulus)</label>
                    <input type="number" name="angkatan" class="form-control" placeholder="Contoh: 2022" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Pekerjaan Sekarang</label>
                    <input type="text" name="pekerjaan_sekarang" class="form-control" placeholder="Kuliah / Bekerja di PT X / Wirausaha">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" name="submit" class="btn btn-success">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>