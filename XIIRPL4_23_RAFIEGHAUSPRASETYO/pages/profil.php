<?php
session_start();
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Desa - Desa Sumberjaya</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        /* Custom Styles */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-nav .nav-link {
            color: #333 !important;
            font-weight: 500;
            padding: 0.8rem 1.2rem;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #007bff !important;
            transform: translateY(-2px);
        }

        .navbar-nav .nav-link.active {
            color: #007bff !important;
        }

        /* Mobile-first responsive design */
        .page-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding-top: 120px;
            padding-bottom: 60px;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .page-header h1 {
            font-size: clamp(2rem, 8vw, 3.5rem);
            font-weight: 700;
            background: linear-gradient(45deg, #1a73e8, #34a853);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
            margin-bottom: 1.5rem;
        }

        .page-header .lead {
            font-size: clamp(1rem, 4vw, 1.25rem);
            margin-bottom: 2rem;
        }

        /* Responsive hero image */
        .hero-image {
            margin-top: 3rem;
            max-width: 100%;
            height: auto;
        }

        @media (min-width: 992px) {
            .hero-image {
                margin-top: 0;
            }
        }

        /* Responsive content cards */
        .content-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 767.98px) {
            .content-card:hover {
                transform: none;
                /* Disable hover effect on mobile */
            }
        }

        /* Responsive section spacing */
        .section-padding {
            padding: 3rem 0;
        }

        @media (max-width: 767.98px) {
            .section-padding {
                padding: 2rem 0;
            }
        }

        /* Mobile navigation improvements */
        @media (max-width: 991.98px) {
            .navbar-toggler {
                border: none;
                background: transparent;
                padding: 0.5rem;
                border-radius: 5px;
                color: #333;
                font-size: 1.2rem;
                display: flex !important;
                align-items: center;
                justify-content: center;
                width: 40px;
                height: 40px;
                position: relative;
                z-index: 1020;
            }

            .navbar-toggler:focus {
                box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
                outline: none;
            }

            .navbar-toggler-icon {
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%280, 0, 0, 0.55%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='m4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
                width: 20px;
                height: 20px;
            }

            .navbar-collapse {
                background: rgba(255, 255, 255, 0.98);
                padding: 1rem;
                border-radius: 10px;
                margin-top: 0.5rem;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
                border: 1px solid rgba(0, 0, 0, 0.05);
                position: absolute;
                top: 100%;
                left: 15px;
                right: 15px;
                z-index: 1010;
                max-height: 70vh;
                overflow-y: auto;
            }

            .navbar-collapse.show {
                display: block !important;
            }

            .navbar-nav .nav-link {
                padding: 0.75rem 1rem;
                border-bottom: 1px solid rgba(0, 0, 0, 0.05);
                color: #333 !important;
                font-weight: 500;
                display: block;
                text-decoration: none;
            }

            .navbar-nav .nav-link:hover {
                background: rgba(0, 123, 255, 0.1);
                color: #007bff !important;
                border-radius: 5px;
                margin: 0 0.5rem;
                transform: none;
            }

            .navbar-nav .nav-link:last-child {
                border-bottom: none;
            }

            /* Ensure navbar brand and toggler stay in place */
            .navbar-brand {
                position: relative;
                z-index: 1020;
            }

            /* Prevent menu from covering the navbar */
            .navbar {
                position: relative;
                z-index: 1020;
            }
        }

        /* Ensure navbar toggler is always visible on mobile */
        @media (max-width: 991.98px) {
            .navbar-toggler {
                display: inline-block !important;
                visibility: visible !important;
                opacity: 1 !important;
                position: relative !important;
                z-index: 1020 !important;
            }

            /* Close mobile menu when clicking outside */
            .navbar-collapse.show {
                animation: slideDown 0.3s ease-out;
            }

            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        }

        /* Responsive demografi cards */
        .demografi-card {
            text-align: center;
            padding: 2rem 1rem;
            border-radius: 15px;
            background: #f8f9fa;
            margin-bottom: 1rem;
        }

        @media (min-width: 768px) {
            .demografi-card {
                padding: 2rem;
                margin-bottom: 0;
            }
        }

        .demografi-icon {
            font-size: clamp(2rem, 6vw, 3rem);
            color: #007bff;
            margin-bottom: 1rem;
        }

        .demografi-number {
            font-size: clamp(2rem, 8vw, 3rem);
            font-weight: 700;
            color: #1a73e8;
            margin-bottom: 0.5rem;
        }

        /* Responsive government structure */
        .gov-structure {
            position: relative;
        }

        .gov-leader {
            text-align: center;
            padding: 2rem;
            background: #f8f9fa;
            border-radius: 15px;
            margin-bottom: 2rem;
        }

        .gov-arrow {
            text-align: center;
            margin: 1rem 0;
            color: #007bff;
        }

        .gov-arrow i {
            font-size: clamp(1.5rem, 4vw, 2rem);
        }

        .gov-staff {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        @media (min-width: 768px) {
            .gov-staff {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 1.5rem;
            }
        }

        .staff-item {
            text-align: center;
            padding: 1.5rem;
            background: #f8f9fa;
            border-radius: 15px;
            transition: all 0.3s ease;
        }

        .staff-item:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }

        @media (max-width: 767.98px) {
            .staff-item:hover {
                transform: none;
            }
        }

        /* Responsive contact section */
        .contact-info {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .contact-info {
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
            }
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .contact-item i {
            color: #007bff;
            margin-right: 1rem;
            margin-top: 0.25rem;
            font-size: 1.25rem;
            min-width: 20px;
        }

        .contact-item strong {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .contact-item p {
            margin: 0;
            color: #666;
            line-height: 1.5;
        }

        /* Responsive text sizes */
        .section-title {
            font-size: clamp(1.5rem, 5vw, 3rem);
            margin-bottom: 1.5rem;
        }

        .section-subtitle {
            font-size: clamp(1rem, 3vw, 1.25rem);
        }

        /* Responsive container spacing */
        .container {
            padding-left: 15px;
            padding-right: 15px;
        }

        @media (min-width: 576px) {
            .container {
                padding-left: 20px;
                padding-right: 20px;
            }
        }

        @media (min-width: 768px) {
            .container {
                padding-left: 25px;
                padding-right: 25px;
            }
        }

        @media (min-width: 992px) {
            .container {
                padding-left: 30px;
                padding-right: 30px;
            }
        }

        /* Touch-friendly elements */
        @media (max-width: 767.98px) {
            .btn {
                min-height: 44px;
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
            }
        }

        /* Responsive footer */
        .footer-section {
            padding: 2rem 0;
        }

        @media (max-width: 767.98px) {
            .footer-section {
                padding: 1.5rem 0;
            }
        }

        /* Image optimization for mobile */
        .img-fluid {
            max-width: 100%;
            height: auto;
        }

        /* Responsive mission list */
        .mission-list {
            list-style: none;
            padding: 0;
        }

        .mission-list li {
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: flex-start;
        }

        .mission-list li:last-child {
            border-bottom: none;
        }

        .mission-list li i {
            color: #28a745;
            margin-right: 1rem;
            margin-top: 0.25rem;
            font-size: 1.1rem;
        }

        /* Responsive vision box */
        .vision-box {
            background: #f8f9fa;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 2rem;
        }

        @media (max-width: 767.98px) {
            .vision-box {
                padding: 1.5rem;
            }
        }

        .vision-box p {
            font-size: clamp(1.1rem, 4vw, 1.25rem);
            font-weight: 600;
            color: #1a73e8;
            margin: 0;
            font-style: italic;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="../index.php">
                <i class="fas fa-landmark me-2"></i>Desa Sumberjaya</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="profil.php">Profil Desa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="layanan-surat.php">Layanan Surat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pengaduan.php">Pengaduan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="berita.php">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="galeri.php">Galeri</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="page-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-2 order-lg-1" data-aos="fade-right">
                    <h1 class="display-4 mb-3">Profil Desa Sumberjaya</h1>
                    <p class="lead text-muted">Mengenal lebih dekat dengan Desa Sumberjaya, sejarah dan visi misi nya.
                    </p>
                </div>
                <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-left">
                    <img src="../assets/images/desa-hero.png" alt="Desa Sumber"
                        class="img-fluid hero-image rounded-3 shadow">
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-12">
                <div class="content-card card mb-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-history fa-2x text-primary me-3"></i>
                            <h2 class="mb-0">Sejarah Desa</h2>
                        </div>
                        <p class="text-muted">Desa Sumberjaya sudah berdiri sejak zaman penjajahan Belanda. Nama
                            Sumberjaya di dapat dari pemekaran desa Lambangsari pada tahun 1967. Pemekaran tersebut
                            menghasilkan banyak desa-desa baru di Kecamatan Tambun Selatan salah satu nya Sumberjaya.
                            Dengan adanya pemekaran di didirikanlah kantor desa Sumberjaya pada 1970 dengan kepala desa
                            pertama Ir Samin. Hingga saat ini kantor desa Sumberjaya masih berdiri dan dipimpin oleh PJ
                            Kepala Desa ibu Ike Rahmawati.</p>
                    </div>
                </div>

                <div class="content-card card mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-bullseye fa-2x text-primary me-3"></i>
                            <h2 class="mb-0">Visi dan Misi</h2>
                        </div>

                        <div class="mb-4">
                            <h4 class="text-primary">Visi</h4>
                            <div class="p-3 bg-light rounded">
                                <p class="mb-0 fw-bold">"Mewujudkan Desa Sumberjaya yang Mandiri, Rukun, dan Sejahtera
                                    melalui pembangunan yang Partisipatif dan Berkelanjutan"</p>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-primary">Misi</h4>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item border-0 ps-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>Meningkatkan kualitas pelayanan
                                    publik
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>Mengembangkan potensi ekonomi
                                    lokal
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>Meningkatkan infrastruktur desa
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>Mengoptimalkan pemanfaatan
                                    teknologi informasi
                                </li>
                                <li class="list-group-item border-0 ps-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>Meningkatkan kesejahteraan
                                    masyarakat
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="content-card card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-chart-pie fa-2x text-primary me-3"></i>
                            <h2 class="mb-0">Demografi</h2>
                        </div>
                        <div class="row g-4">
                            <div class="col-12 col-md-6">
                                <div class="demografi-card">
                                    <i class="fas fa-map demografi-icon"></i>
                                    <h3 class="demografi-number">613</h3>
                                    <p class="text-muted mb-0">Hektar Luas Wilayah</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6">
                                <div class="demografi-card">
                                    <i class="fas fa-users demografi-icon"></i>
                                    <h3 class="demografi-number">106.336</h3>
                                    <p class="text-muted mb-0">Jumlah Penduduk</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="content-card card mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <i class="fas fa-sitemap fa-2x text-primary me-3"></i>
                        <h2 class="mb-0">Struktur Pemerintahan</h2>
                    </div>

                    <!-- Kepala Desa -->
                    <div class="text-center mb-4">
                        <div class="p-3 bg-light rounded-3 d-inline-block">
                            <h4 class="mb-1">Ike Rahmawati</h4>
                            <span class="badge bg-primary">PJ Kepala Desa</span>
                            <div class="text-muted small mt-1">Periode 2025 - 2029</div>
                        </div>
                    </div>

                    <!-- Garis Penghubung -->
                    <div class="text-center mb-4">
                        <i class="fas fa-angles-down fa-2x text-primary"></i>
                    </div>

                    <!-- Sekretaris Desa -->
                    <div class="text-center mb-4">
                        <div class="p-3 bg-light rounded-3 d-inline-block">
                            <h5 class="mb-1">Sain Junaedi</h5>
                            <span class="badge bg-info">Sekretaris Desa</span>
                        </div>
                    </div>

                    <!-- Garis Penghubung -->
                    <div class="text-center mb-4">
                        <i class="fas fa-angles-down fa-2x text-primary"></i>
                    </div>

                    <!-- Kepala Urusan -->
                    <div class="row g-3 justify-content-center">
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <h6 class="mb-1">Marhidin</h6>
                                <span class="badge bg-secondary">Kaur Perencanaan</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <h6 class="mb-1">Ian Alfian</h6>
                                <span class="badge bg-secondary">Kaur Keuangan</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 bg-light rounded-3 h-100">
                                <h6 class="mb-1">Abdul Mukti</h6>
                                <span class="badge bg-secondary">Kaur Umum</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="content-card card mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <i class="fas fa-phone-alt fa-2x text-primary me-3"></i>
                        <h3 class="mb-0">Kontak Desa</h3>
                    </div>
                    <div class="contact-info">
                        <div>
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <strong>Alamat:</strong>
                                    <p>Jl.Raya Sumberjaya No.72 Blok C.9, Sumberjaya, Kecamatan Tambun Selatan<br>
                                        Kecamatan Sumber<br>
                                        Kabupaten Sejahtera</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <strong>Telepon:</strong>
                                    <p>(021) 1234567</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <strong>Email:</strong>
                                    <p>info@desasumber.id</p>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <strong>Jam Operasional:</strong>
                                    <p>Senin - Jumat: 08.00 - 16.00<br>
                                        Sabtu - Minggu: Libur</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-landmark me-2"></i>Desa Sumberjaya</h5>
                    <p class="text-muted">Website resmi Desa Sumberjaya yang menyediakan layanan informasi dan
                        administrasi online untuk meningkatkan pelayanan kepada masyarakat.</p>
                    <div class="social-links mt-4">
                        <a href="#" class="me-3 text-primary"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="me-3 text-info"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="me-3 text-danger"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-success"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-4">Link Cepat</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="profil.php" class="text-muted text-decoration-none">Profil Desa</a>
                        </li>
                        <li class="mb-2"><a href="berita.php" class="text-muted text-decoration-none">Berita</a></li>
                        <li class="mb-2"><a href="galeri.php" class="text-muted text-decoration-none">Galeri</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h6 class="fw-bold mb-4">Layanan</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="layanan-surat.php" class="text-muted text-decoration-none">Layanan
                                Surat</a></li>
                        <li class="mb-2"><a href="pengaduan.php" class="text-muted text-decoration-none">Pengaduan</a>
                        </li>
                        <li class="mb-2"><a href="register.php" class="text-muted text-decoration-none">Pendaftaran</a>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-4">Kontak Kami</h6>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                            Jl.Raya Sumberjaya No.72 Blok C.9, Sumberjaya, Kecamatan Tambun Selatan
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope me-2 text-primary"></i>
                            info@desasumber.id
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-2 text-primary"></i>
                            (021) 1234567
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center text-muted">
                <small>&copy; 2025 Desa Sumberjaya. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init();

        // Navbar scroll effect
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                document.querySelector('.navbar').style.backgroundColor = 'rgba(255, 255, 255, 0.95) !important';
            } else {
                document.querySelector('.navbar').style.backgroundColor = 'rgba(255, 255, 255, 0.9) !important';
            }
        });
    </script>
    <?php include __DIR__ . '/../components/logout_modal.php'; ?>
</body>

</html>