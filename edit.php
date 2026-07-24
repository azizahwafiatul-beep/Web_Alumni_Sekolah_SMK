<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = "SELECT * FROM alumni WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nisn       = $_POST['nisn'];
    $nama       = $_POST['nama'];
    $angkatan   = $_POST['angkatan'];
    $email      = $_POST['email'];
    $no_hp      = $_POST['no_hp'];
    $pekerjaan  = $_POST['pekerjaan_sekarang'];
    $alamat     = $_POST['alamat'];

    $updateQuery = "UPDATE alumni SET 
                    nisn='$nisn', nama='$nama', angkatan='$angkatan', 
                    email='$email', no_hp='$no_hp', pekerjaan_sekarang='$pekerjaan', alamat='$alamat' 
                    WHERE id=$id";
    
    if (mysqli_query($koneksi, $updateQuery)) {
        header("Location: index.php");
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alumni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white">
            <h4 class="mb-0">Edit Data Alumni</h4>
        </div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">NISN</label>
                    <input type="text" name="nisn" class="form-control" value="<?= $data['nisn']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Angkatan</label>
                    <input type="number" name="angkatan" class="form-control" value="<?= $data['angkatan']; ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= $data['email']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= $data['no_hp']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Pekerjaan Sekarang</label>
                    <input type="text" name="pekerjaan_sekarang" class="form-control" value="<?= $data['pekerjaan_sekarang']; ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"><?= $data['alamat']; ?></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="update" class="btn btn-warning text-white">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>