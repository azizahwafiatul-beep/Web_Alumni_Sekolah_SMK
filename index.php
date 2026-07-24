<?php
session_start();

// Cek session login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// 1. Ambil semua data alumni untuk tabel seperti biasa
$query = "SELECT * FROM alumni ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
$total_alumni = mysqli_num_rows($result);

// 2. HITUNG JUMLAH ALUMNI PER KATEGORI UNTUK GRAFIK & CARD
// Mencari data yang mengandung kata kerja/karyawan
$query_kerja  = mysqli_query($koneksi, "SELECT * FROM alumni WHERE pekerjaan_sekarang LIKE '%kerja%' OR pekerjaan_sekarang LIKE '%karyawan%'");
$jml_kerja    = mysqli_num_rows($query_kerja);

// Mencari data yang mengandung kata kuliah/mahasiswa
$query_kuliah = mysqli_query($koneksi, "SELECT * FROM alumni WHERE pekerjaan_sekarang LIKE '%kuliah%' OR pekerjaan_sekarang LIKE '%mahasiswa%'");
$jml_kuliah   = mysqli_num_rows($query_kuliah);

// Sisanya otomatis dianggap mencari kerja atau lainnya
$jml_lainnya  = $total_alumni - ($jml_kerja + $jml_kuliah);

// 3. AMBIL DAFTAR ANGKATAN SECARA DINAMIS UNTUK DROPDOWN FILTER
$query_angkatan = mysqli_query($koneksi, "SELECT DISTINCT angkatan FROM alumni ORDER BY angkatan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Data Alumni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
  body {
    background-image: linear-gradient(rgba(255, 255, 255, 0.75), rgba(255, 255, 255, 0.2)), 
                      url('https://images.unsplash.com/photo-1580582932707-520aed937b7b?q=80&w=1200');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    font-family: 'Segoe UI', Roboto, sans-serif;
}
        
        .main-card {
            border-radius: 15px;
            overflow: hidden;
        }
        .table thead {
            background: linear-gradient(135deg, #0d6efd, #0043a8);
            color: white;
        }
        .stat-card {
            border-radius: 12px;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px); /* Efek melayang sedikit saat kursor di atasnya */
        }
        
        /* CSS KHUSUS UNTUK MEMBUAT PILIHAN UTAMA BERWARNA BIRU BOLD */
        select option[value=""] {
            color: #0d6efd !important;
            font-weight: bold !important;
        }
        /* Membuat teks di select box utama ikut berwarna biru jika dipilih nilai kosong */
        select:has(option[value=""]:checked) {
            color: #0d6efd !important;
            font-weight: bold !important;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark m-0">Dashboard Alumni</h2>
            <p class="text-muted small m-0">Selamat datang kembali, Admin</p>
        </div>
        <a href="logout.php" class="btn btn-outline-danger fw-bold shadow-sm" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
            <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar
        </a>
    </div>

    <div class="row mb-4 g-4">
        <div class="col-lg-7">
            <div class="row g-3">
                <div class="col-12">
                    <div class="card stat-card bg-primary text-white shadow-sm border-0 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 text-uppercase fw-bold small">Total Alumni</h6>
                                <h2 class="fw-bold m-0"><?= $total_alumni; ?> Orang</h2>
                            </div>
                            <i class="fa-solid fa-graduation-cap fa-3x text-white-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card stat-card bg-success text-white shadow-sm border-0 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 text-uppercase fw-bold small">Alumni Bekerja</h6>
                                <h2 class="fw-bold m-0"><?= $jml_kerja; ?> Orang</h2>
                            </div>
                            <i class="fa-solid fa-briefcase fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card stat-card bg-info text-white shadow-sm border-0 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 text-uppercase fw-bold small">Alumni Kuliah</h6>
                                <h2 class="fw-bold m-0"><?= $jml_kuliah; ?> Orang</h2>
                            </div>
                            <i class="fa-solid fa-book-open fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card stat-card bg-warning text-white shadow-sm border-0 p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 text-uppercase fw-bold small">Lainnya</h6>
                                <h2 class="fw-bold m-0"><?= $jml_lainnya; ?> Orang</h2>
                            </div>
                            <i class="fa-solid fa-clock fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0 p-3 h-100" style="border-radius: 12px; background: white;">
                <h6 class="fw-bold text-secondary mb-3"><i class="fa-solid fa-chart-pie me-2"></i>Persentase Status Alumni</h6>
                <div style="height: 160px; position: relative; display: flex; justify-content: center; align-items: center;">
                    <canvas id="grafikAlumni"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card main-card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center border-bottom-0 gap-2">
            <div class="d-flex align-items-center flex-wrap gap-2">
                <h5 class="m-0 fw-bold text-primary me-3"><i class="fa-solid fa-database me-2"></i>Data Tabel Alumni</h5>
                
                <select id="filterAngkatan" class="form-select form-select-sm" style="width: 160px;" onchange="filterData(); ubahWarnaSelect(this)">
                    <option value="">Semua Angkatan</option>
                    <?php while($ang = mysqli_fetch_assoc($query_angkatan)): ?>
                        <option value="<?= $ang['angkatan']; ?>" style="color: #333; font-weight: normal;"><?= $ang['angkatan']; ?></option>
                    <?php endwhile; ?>
                </select>

                <select id="filterStatus" class="form-select form-select-sm" style="width: 160px;" onchange="filterData(); ubahWarnaSelect(this)">
                    <option value="">Semua Status</option>
                    <option value="Kerja" style="color: #333; font-weight: normal;">Kerja / Bekerja</option>
                    <option value="Kuliah" style="color: #333; font-weight: normal;">Kuliah</option>
                    <option value="Lainnya" style="color: #333; font-weight: normal;">Lainnya</option>
                </select>
            </div>
            
            <div class="d-flex gap-2">
                <button onclick="exportExcel()" class="btn btn-outline-success btn-sm fw-bold px-3 shadow-sm">
                    <i class="fa-solid fa-file-excel me-1"></i> Excel
                </button>
                <button onclick="exportPDF()" class="btn btn-outline-danger btn-sm fw-bold px-3 shadow-sm">
                    <i class="fa-solid fa-file-pdf me-1"></i> PDF
                </button>
                <a href="tambah.php" class="btn btn-primary btn-sm fw-bold px-3 shadow-sm">
                    <i class="fa-solid fa-plus me-1"></i> Tambah Alumni
                </a>
            </div>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tabelUtama" class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>NISN</th>
                            <th>Nama Lengkap</th>
                            <th>Angkatan</th>
                            <th>Email</th>
                            <th>No. HP</th>
                            <th>Pekerjaan</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bodyTabel">
                        <?php 
                        $no = 1;
                        mysqli_data_seek($result, 0); // Reset pointer loop data
                        while($row = mysqli_fetch_assoc($result)): 
                        ?>
                        <tr>
                            <td class="ps-4 text-muted fw-bold"><?= $no++; ?></td>
                            <td><span class="badge bg-light text-dark border fw-semibold"><?= $row['nisn']; ?></span></td>
                            <td class="fw-bold text-secondary"><?= $row['nama']; ?></td>
                            <td><span class="badge bg-info text-white target-angkatan"><?= $row['angkatan']; ?></span></td>
                            <td><i class="fa-regular fa-envelope text-muted me-1"></i><?= $row['email']; ?></td>
                            <td><i class="fa-brands fa-whatsapp text-success me-1"></i><?= $row['no_hp']; ?></td>
                            <td><span class="text-capitalize target-status"><?= $row['pekerjaan_sekarang']; ?></span></td>
                            <td class="text-center pe-4">
                                <div class="btn-group" role="group">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-warning fw-bold">
                                        <i class="fa-regular fa-pen-to-square"></i> Edit
                                    </a>
                                    <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-danger fw-bold" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        <i class="fa-regular fa-trash-can"></i> Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

<script>
    // Fungsi pembantu agar warna kotak dropdown dinamis mengikuti pilihan
    function ubahWarnaSelect(elemen) {
        if (elemen.value === "") {
            elemen.style.color = "#0d6efd";
            elemen.style.fontWeight = "bold";
        } else {
            elemen.style.color = "#333";
            elemen.style.fontWeight = "normal";
        }
    }

    // Jalankan sekali saat web pertama kali dimuat
    document.addEventListener("DOMContentLoaded", function() {
        ubahWarnaSelect(document.getElementById("filterAngkatan"));
        ubahWarnaSelect(document.getElementById("filterStatus"));
    });

    // LOGIKA JAVASCRIPT FILTER DATA ALUMNI
    function filterData() {
        const nilaiAngkatan = document.getElementById("filterAngkatan").value;
        const nilaiStatus = document.getElementById("filterStatus").value.toLowerCase();
        
        const tabel = document.getElementById("bodyTabel");
        const baris = tabel.getElementsByTagName("tr");

        for (let i = 0; i < baris.length; i++) {
            const kolomAngkatan = baris[i].querySelector(".target-angkatan").textContent.trim();
            const kolomStatus = baris[i].querySelector(".target-status").textContent.trim().toLowerCase();

            const cocokAngkatan = (nilaiAngkatan === "" || kolomAngkatan === nilaiAngkatan);
            
            let cocokStatus = false;
            if (nilaiStatus === "") {
                cocokStatus = true;
            } else if (nilaiStatus === "kerja") {
                if (kolomStatus.includes("kerja") || kolomStatus.includes("karyawan")) cocokStatus = true;
            } else if (nilaiStatus === "kuliah") {
                if (kolomStatus.includes("kuliah") || kolomStatus.includes("mahasiswa")) cocokStatus = true;
            } else if (nilaiStatus === "lainnya") {
                if (!kolomStatus.includes("kerja") && !kolomStatus.includes("karyawan") && !kolomStatus.includes("kuliah") && !kolomStatus.includes("mahasiswa")) cocokStatus = true;
            }

            if (cocokAngkatan && cocokStatus) {
                baris[i].style.display = "";
            } else {
                baris[i].style.display = "none";
            }
        }
    }

    // ==========================================
    // FUNGSI LOGIKA EKSPOR DATA KE EXCEL
    // ==========================================
    function exportExcel() {
        const baris = document.querySelectorAll("#bodyTabel tr");
        let dataUrut = [];
        
        // Ambil Header Tabel (Kecuali kolom Aksi)
        dataUrut.push(["No", "NISN", "Nama Lengkap", "Angkatan", "Email", "No. HP", "Pekerjaan"]);

        let counter = 1;
        baris.forEach(row => {
            // Hanya ambil baris data yang sedang terlihat/tidak disembunyikan oleh filter
            if (row.style.display !== "none") {
                const cells = row.getElementsByTagName("td");
                dataUrut.push([
                    counter++,
                    cells[1].textContent.trim(),
                    cells[2].textContent.trim(),
                    cells[3].textContent.trim(),
                    cells[4].textContent.trim(),
                    cells[5].textContent.trim(),
                    cells[6].textContent.trim()
                ]);
            }
        });

        const worksheet = XLSX.utils.aoa_to_sheet(dataUrut);
        const workbook = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(workbook, worksheet, "Data Alumni");
        XLSX.writeFile(workbook, "Laporan_Data_Alumni.xlsx");
    }

    // ==========================================
    // FUNGSI LOGIKA EKSPOR DATA KE PDF
    // ==========================================
    function exportPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('l', 'mm', 'a4'); // Format Landscape A4

        doc.setFont("Helvetica", "bold");
        doc.setFontSize(16);
        doc.text("LAPORAN DATA ALUMNI", 14, 15);
        
        doc.setFont("Helvetica", "normal");
        doc.setFontSize(10);
        doc.text("Dicetak pada tanggal: " + new Date().toLocaleDateString('id-ID'), 14, 21);

        const baris = document.querySelectorAll("#bodyTabel tr");
        let isiTabelPDF = [];

        let counter = 1;
        baris.forEach(row => {
            // Hanya mengambil data yang lolos filter
            if (row.style.display !== "none") {
                const cells = row.getElementsByTagName("td");
                isiTabelPDF.push([
                    counter++,
                    cells[1].textContent.trim(),
                    cells[2].textContent.trim(),
                    cells[3].textContent.trim(),
                    cells[4].textContent.trim(),
                    cells[5].textContent.trim(),
                    cells[6].textContent.trim()
                ]);
            }
        });

        doc.autoTable({
            startY: 25,
            head: [["No", "NISN", "Nama Lengkap", "Angkatan", "Email", "No. HP", "Pekerjaan"]],
            body: isiTabelPDF,
            theme: 'grid',
            headStyles: { fillColor: [13, 110, 253] }, // Menyesuaikan warna biru Bootstrap utama kamu
            styles: { fontSize: 9 }
        });

        doc.save("Laporan_Data_Alumni.pdf");
    }

    // KONFIGURASI GRAFIK ALUMNI
    const ctx = document.getElementById('grafikAlumni');
    
    if (ctx) {
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Bekerja', 'Kuliah', 'Lainnya / Mencari Kerja'],
                datasets: [{
                    data: [<?= $jml_kerja; ?>, <?= $jml_kuliah; ?>, <?= $jml_lainnya; ?>],
                    backgroundColor: [
                        '#198754', // Hijau (Bekerja)
                        '#0dcaf0', // Biru Muda (Kuliah)
                        '#ffc107'  // Kuning (Lainnya)
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false, 
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    }
</script>
</body>
</html>