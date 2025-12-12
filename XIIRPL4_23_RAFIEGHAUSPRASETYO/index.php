<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desa Sumberjaya - Website Resmi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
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

        /* Mobile-first responsive design */
        .hero-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 0 60px 0;
            /* Account for fixed navbar */
        }

        .hero-text h1 {
            font-size: clamp(2rem, 8vw, 3.5rem);
            /* Responsive font size */
            font-weight: 700;
            margin-bottom: 1.5rem;
            background: linear-gradient(45deg, #1a73e8, #34a853);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }

        .hero-text .lead {
            font-size: clamp(1rem, 4vw, 1.25rem);
            margin-bottom: 2rem;
        }

        /* Responsive button layout */
        .hero-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            align-items: flex-start;
        }

        @media (min-width: 576px) {
            .hero-buttons {
                flex-direction: row;
                align-items: center;
            }
        }

        .btn-responsive {
            width: 100%;
            margin-bottom: 0.5rem;
        }

        @media (min-width: 576px) {
            .btn-responsive {
                width: auto;
                margin-bottom: 0;
            }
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

        /* Service cards responsive */
        .service-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        @media (max-width: 767.98px) {
            .service-card:hover {
                transform: none;
                /* Disable hover effect on mobile */
            }
        }

        .service-icon {
            font-size: clamp(2rem, 6vw, 2.5rem);
            margin-bottom: 1.5rem;
            color: #007bff;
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

        /* Responsive footer */
        .footer-section {
            padding: 2rem 0;
        }

        @media (max-width: 767.98px) {
            .footer-section {
                padding: 1.5rem 0;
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

        /* Touch-friendly buttons */
        @media (max-width: 767.98px) {
            .btn {
                min-height: 44px;
                /* iOS touch target minimum */
                padding: 0.75rem 1.5rem;
                font-size: 1rem;
            }
        }

        /* Responsive text sizes */
        .section-title {
            font-size: clamp(1.5rem, 5vw, 3rem);
        }

        .section-subtitle {
            font-size: clamp(0.9rem, 3vw, 1.1rem);
        }

        /* Image optimization for mobile */
        .img-fluid {
            max-width: 100%;
            height: auto;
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
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.php">
                <i class="fas fa-landmark me-2"></i>Desa Sumberjaya</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/profil.php">Profil Desa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/layanan-surat.php">Layanan Surat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/pengaduan.php">Pengaduan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/berita.php">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pages/galeri.php">Galeri</a>
                    </li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="pages/logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="pages/login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 order-2 order-lg-1" data-aos="fade-right" data-aos-duration="1000">
                    <div class="hero-text">
                        <h1>Selamat Datang di Desa Sumberjaya</h1>
                        <p class="lead mb-4 text-muted">Membangun desa cerdas melalui teknologi digital dan pelayanan
                            prima untuk masyarakat yang lebih sejahtera.</p>
                        <div class="hero-buttons">
                            <a href="pages/layanan-surat.php"
                                class="btn btn-primary btn-lg rounded-pill btn-responsive">
                                <i class="fas fa-file-alt me-2"></i>Layanan Surat
                            </a>
                            <a href="pages/pengaduan.php"
                                class="btn btn-outline-primary btn-lg rounded-pill btn-responsive">
                                <i class="fas fa-comments me-2"></i>Pengaduan
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-left" data-aos-duration="1000">
                    <img src="assets/images/desa-hero.png" class="img-fluid hero-image" alt="Desa Sumber"
                        style="border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                </div>
            </div>
        </div>
    </div>

    <!-- Layanan Section -->
    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h6 class="text-primary fw-bold">LAYANAN KAMI</h6>
            <h2 class="display-5 fw-bold mb-3">Solusi Digital untuk Masyarakat</h2>
            <p class="text-muted">Nikmati kemudahan layanan administrasi desa melalui platform digital kami</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card card h-100 p-4">
                    <div class="card-body text-center">
                        <div class="service-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4 class="card-title mb-3">Layanan Surat Online</h4>
                        <p class="card-text text-muted mb-4">Ajukan berbagai surat keterangan secara online dengan
                            mudah, cepat, dan efisien.</p>
                        <a href="pages/layanan-surat.php" class="btn btn-outline-primary rounded-pill">
                            <i class="fas fa-arrow-right me-2"></i>Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card card h-100 p-4">
                    <div class="card-body text-center">
                        <div class="service-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h4 class="card-title mb-3">Pengaduan Masyarakat</h4>
                        <p class="card-text text-muted mb-4">Sampaikan aspirasi dan keluhan Anda untuk Desa Sumberjaya
                            yang lebih baik.</p>
                        <a href="pages/pengaduan.php" class="btn btn-outline-primary rounded-pill">
                            <i class="fas fa-arrow-right me-2"></i>Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card card h-100 p-4">
                    <div class="card-body text-center">
                        <div class="service-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <h4 class="card-title mb-3">Informasi & Berita</h4>
                        <p class="card-text text-muted mb-4">Dapatkan informasi terbaru seputar kegiatan dan
                            perkembangan desa.</p>
                        <a href="pages/berita.php" class="btn btn-outline-primary rounded-pill">
                            <i class="fas fa-arrow-right me-2"></i>Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light footer-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-lg-4 text-center text-lg-start">
                    <h5 class="fw-bold mb-4"><i class="fas fa-landmark me-2"></i>Desa Sumberjaya</h5>
                    <p class="text-muted mb-4">Website resmi Desa Sumberjaya yang menyediakan layanan informasi dan
                        administrasi online untuk meningkatkan pelayanan kepada masyarakat.</p>
                    <div class="social-links mt-4 d-flex justify-content-center justify-content-lg-start">
                        <a href="#" class="me-3 text-primary"><i class="fab fa-facebook-f fa-lg"></i></a>
                        <a href="#" class="me-3 text-info"><i class="fab fa-twitter fa-lg"></i></a>
                        <a href="#" class="me-3 text-danger"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-success"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <h6 class="fw-bold mb-4">Link Cepat</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="pages/profil.php" class="text-muted text-decoration-none">Profil
                                Desa</a></li>
                        <li class="mb-2"><a href="pages/berita.php" class="text-muted text-decoration-none">Berita</a>
                        </li>
                        <li class="mb-2"><a href="pages/galeri.php" class="text-muted text-decoration-none">Galeri</a>
                        </li>
                    </ul>
                </div>
                <div class="col-6 col-md-3 col-lg-3">
                    <h6 class="fw-bold mb-4">Layanan</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="pages/layanan-surat.php"
                                class="text-muted text-decoration-none">Layanan Surat</a></li>
                        <li class="mb-2"><a href="pages/pengaduan.php"
                                class="text-muted text-decoration-none">Pengaduan</a></li>
                        <li class="mb-2"><a href="pages/register.php"
                                class="text-muted text-decoration-none">Pendaftaran</a></li>
                    </ul>
                </div>
                <div class="col-12 col-md-6 col-lg-3">
                    <h6 class="fw-bold mb-4">Kontak Kami</h6>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                            <small>Jl.Raya Sumberjaya No.72 Blok C.9, Sumberjaya, Kecamatan Tambun Selatan</small>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope me-2 text-primary"></i>
                            <small>info@desasumber.id</small>
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-2 text-primary"></i>
                            <small>(021) 1234567</small>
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

    <?php include __DIR__ . '/components/logout_modal.php'; ?>
</body>

</html>