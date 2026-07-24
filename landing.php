<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Alumni SMK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
         body {
    font-family: 'Segoe UI', Roboto, sans-serif;
    /* Mengganti background hitam luar menjadi gambar sekolah yang cerah */
    background-image: linear-gradient(rgba(15, 23, 42, 0.2), rgba(15, 23, 42, 0.2)), 
                      url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=1200');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed; /* Membuat background foto tetap diam saat di-scroll */
    
    color: #ffffff;
    padding-bottom: 50px;
}
        }
        
        /* NAVBAR MODERN EFFECT */
        .navbar {
            transition: all 0.4s ease;
            padding: 20px 0;
        }
        .navbar.scrolled {
            background-color: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(10px);
            padding: 12px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        .nav-link {
            font-weight: 500;
            transition: color 0.3s;
        }
        .nav-link:hover {
            color: #38bdf8 !important;
        }

       /* BLOK UTAMA KONSISTEN DENGAN LATAR BELAKANG FOTO SEKOLAH (LEBIH JELAS) */
        .premium-section {
            /* Kepekatan dikurangi menjadi 0.65 agar gambar di belakang lebih terlihat jelas */
            background-image: linear-gradient(rgba(152, 166, 201, 0.55), rgba(128, 137, 160, 0.55)), 
                              url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=1200');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            overflow: hidden;
            padding: 100px 0;
            border-radius: 40px;
            margin-top: 25px;
            margin-bottom: 25px;
            box-shadow: 0 20px 40px rgb(217, 195, 195);
            border: 1px solid rgb(246, 239, 239);
        }
        
        /* ORNAMEN SELEKTIF GLOWING DI BELAKANG */
        .premium-section::before {
            content: '';
            position: absolute;
            top: -10%;
            right: -5%;
            width: 400px;
            height: 400px;
            background: rgba(59, 130, 246, 0.15);
            filter: blur(80px);
            border-radius: 50%;
            pointer-events: none;
        }

        /* ANIMASI ICON MENGAPUNG (FLOATING) */
        .floating-icon {
            animation: floatY 5s ease-in-out infinite;
            filter: drop-shadow(0 15px 30px rgba(56, 189, 248, 0.4));
        }
        @keyframes floatY {
            0% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(3deg); }
            100% { transform: translateY(0px) rotate(0deg); }
        }

        /* TOMBOL INTERAKTIF */
        .btn-primary-custom {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
        }
        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.5);
            color: white;
        }
        .btn-outline-custom {
            border: 2px solid rgba(255, 255, 255, 0.4);
            color: white;
            transition: all 0.3s ease;
        }
        .btn-outline-custom:hover {
            background-color: white;
            color: #0f172a;
            border-color: white;
            transform: translateY(-3px);
        }

        /* KARTU FITUR TRANSPARAN KACA (GLASSMORPHISM) */
        .glass-feature-card {
            background: rgba(255, 255, 255, 0.03) !important;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            padding: 40px 30px;
            border-radius: 25px;
            transition: all 0.4s ease;
        }
        .glass-feature-card:hover {
            transform: translateY(-10px);
            background: rgba(247, 245, 245, 0.08) !important;
            border-color: rgba(56, 189, 248, 0.5) !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
        }
        .icon-shape-premium {
            width: 60px;
            height: 60px;
            background: rgba(56, 189, 248, 0.15);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top bg-transparent">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4" href="#">
                <i class="fa-solid fa-graduation-cap me-2 text-info"></i>SI-ALUMNI
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-info text-dark fw-bold px-4 rounded-pill shadow-sm" href="login.php">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk Sistem
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container px-md-4 pt-5">
        <div class="premium-section text-white px-4 mt-5">
            <div class="container position-relative">
                <div class="row align-items-center g-5">
                    <div class="col-lg-7 text-center text-lg-start">
                        <span class="badge bg-info text-dark mb-3 fw-bold px-3 py-2 rounded-pill shadow-sm">Pusat Data Alumni v1.0</span>
                        <h1 class="display-4 fw-bold mb-3 lh-base">Jaga Silaturahmi,<br><span class="text-info">Bangun Sinergi</span> Alumni SMK</h1>
                        <p class="lead text-white-50 mb-4 fs-6">Selamat datang di Aplikasi Pengelolaan Data Alumni. Wadah resmi untuk mendata, memantau perkembangan karir, dan mempererat jejaring komunikasi antar lulusan sekolah.</p>
                        <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                            <a href="login.php" class="btn btn-primary-custom fw-bold px-4 py-3 rounded-pill">Lihat Data Alumni</a>
                            <a href="login.php" class="btn btn-outline-custom fw-bold px-4 py-3 rounded-pill">Registrasi Baru</a>
                        </div>
                    </div>
                    <div class="col-lg-5 text-center d-none d-lg-block">
                        <i class="fa-solid fa-graduation-cap text-info floating-icon" style="font-size: 200px; opacity: 0.9;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container px-md-4" id="tentang">
        <div class="premium-section text-white px-4">
            <div class="container position-relative">
                <div class="row align-items-center g-5">
                    <div class="col-lg-5 text-center d-none d-lg-block">
                        <i class="fa-solid fa-circle-info text-info floating-icon" style="font-size: 180px; opacity: 0.9;"></i>
                    </div>
                    <div class="col-lg-7 text-center text-lg-start">
                        <span class="badge bg-primary text-white mb-3 fw-bold px-3 py-2 rounded-pill shadow-sm">Tracer Study</span>
                        <h1 class="display-4 fw-bold mb-3 lh-base">Sistem Informasi<br><span class="text-info">Penelusuran Lulusan</span></h1>
                        <p class="lead text-white-50 mb-4 fs-6">Platform ini dirancang khusus untuk mempermudah sekolah dalam melakukan tracking atau pelacakan para alumni. Data yang diinputkan sangat berharga untuk keperluan validasi akreditasi sekolah, pemetaan kebutuhan dunia kerja, serta membangun ikatan komunikasi yang kokoh.</p>
                        <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                            <a href="#fitur" class="btn btn-outline-custom fw-bold px-4 py-3 rounded-pill">Pelajari Fitur Sistem →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container px-md-4" id="fitur">
        <div class="premium-section text-white px-4">
            <div class="container position-relative">
                
                <div class="text-center mb-5">
                    <span class="badge bg-warning text-dark mb-3 fw-bold px-3 py-2 rounded-pill shadow-sm">Fitur Utama</span>
                    <h2 class="display-5 fw-bold m-0">Kemudahan <span class="text-info">Pengelolaan</span> Sistem</h2>
                </div>
                
                <div class="row g-4 justify-content-center">
                    <div class="col-md-4">
                        <div class="card glass-feature-card h-100">
                            <div class="icon-shape-premium"><i class="fa-solid fa-users fa-xl"></i></div>
                            <h4 class="fw-bold text-white mb-3">Manajemen Data</h4>
                            <p class="text-white-50 small mb-0">Penyimpanan riwayat angkatan, kontak personal, serta biodata alumni secara terpusat, terstruktur, dan aman pada database sistem.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card glass-feature-card h-100">
                            <div class="icon-shape-premium"><i class="fa-solid fa-chart-line fa-xl"></i></div>
                            <h4 class="fw-bold text-white mb-3">Pelacakan Karir</h4>
                            <p class="text-white-50 small mb-0">Memantau status perkembangan alumni secara real-time, baik yang melanjutkan studi kuliah, berwirausaha, maupun yang sudah bekerja.</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card glass-feature-card h-100">
                            <div class="icon-shape-premium"><i class="fa-solid fa-shield-halved fa-xl"></i></div>
                            <h4 class="fw-bold text-white mb-3">Keamanan Akses</h4>
                            <p class="text-white-50 small mb-0">Proteksi data berlapis dengan enkripsi password akun login Admin autentik untuk mencegah kebocoran informasi.</p>
                        </div>
                    </div>
                </div> </div>
        </div>
    </div>

    <footer class="text-white-50 text-center py-4 mt-5" style="background-color: #0b0f19; border-top: 1px solid rgba(255,255,255,0.05);">
        <div class="container">
            <p class="small m-0">&copy; 2026 Sistem Informasi Alumni SMK. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        window.addEventListener('scroll', function () {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>