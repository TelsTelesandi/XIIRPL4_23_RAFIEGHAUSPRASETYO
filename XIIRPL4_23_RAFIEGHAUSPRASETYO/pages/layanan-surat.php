x
<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';

// Debug session dan koneksi
echo "<!-- Debug Info:
Session: " . print_r($_SESSION, true) . "
Connection: " . ($conn ? "Connected" : "Not connected") . "
-->";

// Cek apakah user sudah login - redirect ke halaman login jika belum
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Anda harus login terlebih dahulu untuk mengakses layanan surat.";
    header("Location: /desasumber/pages/login.php");
    exit();
}

// Ambil data user
$user_id = $_SESSION['user_id'];
$query_user = "SELECT * FROM users WHERE id = $user_id";
$result_user = mysqli_query($conn, $query_user);

if (!$result_user) {
    die("Error in query: " . mysqli_error($conn));
}

$user = mysqli_fetch_assoc($result_user);

if (!$user) {
    die("No user found with ID: " . $user_id);
}

// Cek kelengkapan data user
$required_fields = ['nama_lengkap', 'nik', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'pekerjaan', 'alamat'];
$missing_fields = [];
foreach ($required_fields as $field) {
    if (empty($user[$field])) {
        $missing_fields[] = $field;
    }
}

if (!empty($missing_fields)) {
    echo '<div class="alert alert-warning">Mohon lengkapi data profil Anda: ' . implode(', ', $missing_fields) . '</div>';
}

// Definisi persyaratan untuk setiap jenis surat
$persyaratan_surat = [
    'Surat Keterangan Domisili' => [
        'KTP (Wajib)',
        'Kartu Keluarga (Wajib)',
        'Surat Pengantar RT/RW (Wajib)'
    ],
    'Surat Keterangan Tidak Mampu' => [
        'KTP (Wajib)',
        'Kartu Keluarga (Wajib)',
        'Surat Pengantar RT/RW (Wajib)',
        'Surat Pernyataan Tidak Mampu'
    ],
    'Surat Keterangan Usaha' => [
        'KTP (Wajib)',
        'Kartu Keluarga (Wajib)',
        'Surat Pengantar RT/RW (Wajib)',
        'Foto Usaha',
        'Surat Pernyataan Kepemilikan Usaha'
    ],
    'Surat Keterangan Kematian' => [
        'KTP Almarhum/ah (Wajib)',
        'Kartu Keluarga (Wajib)',
        'Surat Pengantar RT/RW (Wajib)',
        'Surat Keterangan dari Rumah Sakit/Dokter (jika ada)'
    ]
];

// Proses pengajuan surat
if (isset($_POST['ajukan_surat'])) {
    // Debug information
    error_log("Form submitted: " . print_r($_POST, true));
    error_log("Files submitted: " . print_r($_FILES, true));

    $jenis_surat = mysqli_real_escape_string($conn, $_POST['jenis_surat']);
    $keperluan = mysqli_real_escape_string($conn, $_POST['keperluan']);

    // Business fields (for Surat Keterangan Usaha)
    $nama_usaha = isset($_POST['nama_usaha']) ? mysqli_real_escape_string($conn, $_POST['nama_usaha']) : '';
    $alamat_usaha = isset($_POST['alamat_usaha']) ? mysqli_real_escape_string($conn, $_POST['alamat_usaha']) : '';
    $jenis_usaha = isset($_POST['jenis_usaha']) ? mysqli_real_escape_string($conn, $_POST['jenis_usaha']) : '';

    // Death fields (for Surat Keterangan Kematian)
    $tanggal_kematian = isset($_POST['tanggal_kematian']) ? mysqli_real_escape_string($conn, $_POST['tanggal_kematian']) : '';
    $sebab_kematian = isset($_POST['sebab_kematian']) ? mysqli_real_escape_string($conn, $_POST['sebab_kematian']) : '';
    $tempat_kematian = isset($_POST['tempat_kematian']) ? mysqli_real_escape_string($conn, $_POST['tempat_kematian']) : '';

    // Array untuk menyimpan nama file yang diupload
    $uploaded_files = [];
    $upload_dir = "../uploads/persyaratan/";

    // Pastikan direktori upload ada
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Fungsi untuk cek ukuran dan tipe file
    function validateFile($file)
    {
        // Cek ukuran file (maksimal 2MB)
        if ($file['size'] > 2097152) {
            return "Ukuran file terlalu besar (maksimal 2MB)";
        }

        // Cek tipe file
        $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($fileType != "pdf" && $fileType != "jpg" && $fileType != "jpeg" && $fileType != "png") {
            return "Tipe file tidak diizinkan (hanya PDF, JPG, JPEG, PNG)";
        }

        return true;
    }

    // Fungsi untuk upload file
    function uploadFile($file, $prefix)
    {
        global $upload_dir;
        $fileName = $prefix . "_" . time() . "_" . basename($file["name"]);
        $targetFile = $upload_dir . $fileName;

        // Cek tipe file (hanya izinkan PDF dan gambar)
        $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        if ($fileType != "pdf" && $fileType != "jpg" && $fileType != "jpeg" && $fileType != "png") {
            return false;
        }

        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            return $fileName;
        }
        return false;
    }

    // Upload KTP
    if (isset($_FILES['ktp']) && $_FILES['ktp']['error'] == 0) {
        // Validasi file KTP
        $validasi = validateFile($_FILES['ktp']);
        if ($validasi !== true) {
            $error = "KTP: " . $validasi;
            return;
        }

        $ktp = uploadFile($_FILES['ktp'], 'ktp');
        if (!$ktp) {
            $error = "Error uploading KTP";
            return;
        }
        $uploaded_files['ktp'] = $ktp;
    } else {
        $error = "KTP wajib diupload";
        return;
    }

    // Upload KK
    if (isset($_FILES['kk']) && $_FILES['kk']['error'] == 0) {
        // Validasi file KK
        $validasi = validateFile($_FILES['kk']);
        if ($validasi !== true) {
            $error = "Kartu Keluarga: " . $validasi;
            return;
        }

        $kk = uploadFile($_FILES['kk'], 'kk');
        if (!$kk) {
            $error = "Error uploading KK";
            return;
        }
        $uploaded_files['kk'] = $kk;
    } else {
        $error = "Kartu Keluarga wajib diupload";
        return;
    }

    // Upload Surat Pengantar RT/RW
    if (isset($_FILES['surat_pengantar']) && $_FILES['surat_pengantar']['error'] == 0) {
        // Validasi file Surat Pengantar
        $validasi = validateFile($_FILES['surat_pengantar']);
        if ($validasi !== true) {
            $error = "Surat Pengantar: " . $validasi;
            return;
        }

        $surat_pengantar = uploadFile($_FILES['surat_pengantar'], 'pengantar');
        if (!$surat_pengantar) {
            $error = "Error uploading Surat Pengantar";
            return;
        }
        $uploaded_files['surat_pengantar_rt'] = $surat_pengantar;
    } else {
        $error = "Surat Pengantar RT/RW wajib diupload";
        return;
    }

    // Upload dokumen tambahan sesuai jenis surat
    if (isset($_FILES['dokumen_tambahan']) && $_FILES['dokumen_tambahan']['error'] == 0) {
        // Validasi file dokumen tambahan
        $validasi = validateFile($_FILES['dokumen_tambahan']);
        if ($validasi !== true) {
            $error = "Dokumen Tambahan: " . $validasi;
            return;
        }

        $dokumen_tambahan = uploadFile($_FILES['dokumen_tambahan'], 'tambahan');
        if (!$dokumen_tambahan) {
            $error = "Error uploading dokumen tambahan";
            return;
        }
        $uploaded_files['dokumen_pendukung'] = $dokumen_tambahan;
    }

    if (!isset($error)) {
        // Convert uploaded_files array to JSON for storage
        $persyaratan_json = json_encode($uploaded_files);

        // Auto-generate nomer_surat per jenis_surat (independent counters)
        $q_max = "SELECT MAX(CAST(nomer_surat AS UNSIGNED)) as max_nomor FROM surat WHERE jenis_surat = ?";
        $st_max = mysqli_prepare($conn, $q_max);
        mysqli_stmt_bind_param($st_max, 's', $jenis_surat);
        mysqli_stmt_execute($st_max);
        $res_max = mysqli_stmt_get_result($st_max);
        $row_max = mysqli_fetch_assoc($res_max);
        $nomer_surat = ($row_max['max_nomor'] ?? 0) + 1;

        $query = "INSERT INTO surat (
            user_id, jenis_surat, nomer_surat, keperluan, 
            nama_pemohon, nik_pemohon, tempat_lahir, tanggal_lahir,
            jenis_kelamin, agama, pekerjaan, alamat,
            nama_usaha, alamat_usaha, jenis_usaha,
            tanggal_kematian, sebab_kematian, tempat_kematian,
            ktp, kk, surat_pengantar_rt, dokumen_pendukung, status
        ) VALUES (
            $user_id, '$jenis_surat', '$nomer_surat', '$keperluan',
            '{$user['nama_lengkap']}', '{$user['nik']}', '{$user['tempat_lahir']}', '{$user['tanggal_lahir']}',
            '{$user['jenis_kelamin']}', '{$user['agama']}', '{$user['pekerjaan']}', '{$user['alamat']}',
            '$nama_usaha', '$alamat_usaha', '$jenis_usaha',
            " . (!empty($tanggal_kematian) ? "'$tanggal_kematian'" : "NULL") . ", '$sebab_kematian', '$tempat_kematian',
            '{$uploaded_files['ktp']}', '{$uploaded_files['kk']}', '{$uploaded_files['surat_pengantar_rt']}',
            " . (isset($uploaded_files['dokumen_pendukung']) ? "'{$uploaded_files['dokumen_pendukung']}'" : "NULL") . ",
            'pending')";

        if (mysqli_query($conn, $query)) {
            $success = "Pengajuan surat berhasil dikirim!";
        } else {
            $error = "Terjadi kesalahan! Silahkan coba lagi.";
        }
    }
}

// Pagination for letter history
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Get filter jenis surat
$jenis_surat_filter = isset($_GET['jenis_surat']) ? mysqli_real_escape_string($conn, $_GET['jenis_surat']) : '';

// Build where clause
$where_clause = "user_id = $user_id";
if ($jenis_surat_filter) {
    $where_clause .= " AND jenis_surat = '$jenis_surat_filter'";
}

// Get total records for pagination
$total_query = "SELECT COUNT(*) as count FROM surat WHERE $where_clause";
$total_result = mysqli_query($conn, $total_query);
$total_records = mysqli_fetch_assoc($total_result)['count'];
$total_pages = ceil($total_records / $per_page);

// Ambil daftar pengajuan surat user dengan pagination
$query_surat = "SELECT * FROM surat WHERE $where_clause ORDER BY created_at DESC LIMIT $offset, $per_page";
$result_surat = mysqli_query($conn, $query_surat);

if (!$result_surat) {
    die("Error in query: " . mysqli_error($conn));
}

// Debug information
echo "<!-- Debug Info:
User ID: " . $user_id . "
Query: " . $query_surat . "
Number of rows: " . mysqli_num_rows($result_surat) . "
Total records: " . $total_records . "
Total pages: " . $total_pages . "
-->";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Surat - Desa Sumberjaya</title>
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

        .page-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding-top: 120px;
            padding-bottom: 60px;
        }

        .page-header h1 {
            font-weight: 700;
            background: linear-gradient(45deg, #1a73e8, #34a853);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .content-card {
            border: none;
            border-radius: 15px;
            transition: all 0.3s ease;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .content-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 0.75rem 1.2rem;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.1);
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(45deg, #1a73e8, #34a853);
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 115, 232, 0.4);
        }

        .persyaratan-list {
            list-style: none;
            padding-left: 0;
        }

        .persyaratan-list li {
            padding: 0.5rem 0;
            position: relative;
            padding-left: 1.5rem;
        }

        .persyaratan-list li:before {
            content: "•";
            color: #007bff;
            font-weight: bold;
            position: absolute;
            left: 0;
        }

        .table {
            border-radius: 15px;
            overflow: hidden;
        }

        .badge {
            padding: 0.5rem 1rem;
            border-radius: 30px;
            font-weight: 500;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            border: none;
            margin: 0 3px;
            border-radius: 5px;
            color: #6c757d;
            transition: all 0.3s ease;
        }

        .pagination .page-link:hover {
            background-color: #f0f0f0;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(45deg, #1a73e8, #34a853);
            color: white;
        }

        .pagination .page-item.disabled .page-link {
            color: #ccc;
            cursor: not-allowed;
        }

        /* Modal improvements for better functionality */
        .modal-backdrop {
            z-index: 1040 !important;
        }

        .modal {
            z-index: 1050 !important;
        }

        .modal-dialog {
            max-width: 900px;
        }

        /* Ensure navbar stays below modal */
        .navbar {
            z-index: 1030 !important;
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
                        <a class="nav-link" href="profil.php">Profil Desa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="layanan-surat.php">Layanan Surat</a>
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
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-4 mb-3">Layanan Surat Online</h1>
                    <p class="lead text-muted">Ajukan permohonan surat keterangan secara online dengan mudah, cepat, dan
                        efisien.</p>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="../assets/images/desa-hero.png" alt="Layanan Surat" class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-4">
                <div class="content-card card mb-4" data-aos="fade-up">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-file-alt fa-2x text-primary me-3"></i>
                            <h4 class="mb-0">Pengajuan Surat</h4>
                        </div>
                        <?php if (isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data">
                            <?php
                            // Debug form submission
                            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                echo '<div class="alert alert-info">Form submitted!</div>';
                                echo "<!-- Debug POST data: " . print_r($_POST, true) . " -->";
                                echo "<!-- Debug FILES data: " . print_r($_FILES, true) . " -->";
                            }
                            ?>


                            <div class="content-card card mb-4">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="fas fa-user fa-2x text-primary me-3"></i>
                                        <h5 class="card-title mb-0">Data Pemohon</h5>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <tr>
                                                <td class="text-muted" width="150">
                                                    <i class="fas fa-user-circle me-2"></i>Nama Lengkap
                                                </td>
                                                <td class="fw-medium">: <?php echo $user['nama_lengkap']; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">
                                                    <i class="fas fa-id-card me-2"></i>NIK
                                                </td>
                                                <td class="fw-medium">: <?php echo $user['nik']; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">
                                                    <i class="fas fa-birthday-cake me-2"></i>TTL
                                                </td>
                                                <td class="fw-medium">:
                                                    <?php echo $user['tempat_lahir'] . ', ' . date('d/m/Y', strtotime($user['tanggal_lahir'])); ?>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">
                                                    <i class="fas fa-venus-mars me-2"></i>Jenis Kelamin
                                                </td>
                                                <td class="fw-medium">: <?php echo $user['jenis_kelamin']; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">
                                                    <i class="fas fa-pray me-2"></i>Agama
                                                </td>
                                                <td class="fw-medium">: <?php echo $user['agama']; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">
                                                    <i class="fas fa-briefcase me-2"></i>Pekerjaan
                                                </td>
                                                <td class="fw-medium">: <?php echo $user['pekerjaan']; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">
                                                    <i class="fas fa-map-marker-alt me-2"></i>Alamat
                                                </td>
                                                <td class="fw-medium">: <?php echo $user['alamat']; ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="jenis_surat" class="form-label">
                                    <i class="fas fa-file-signature text-primary me-2"></i>Jenis Surat
                                </label>
                                <select class="form-select" id="jenis_surat" name="jenis_surat" required>
                                    <option value="">Pilih Jenis Surat</option>
                                    <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
                                    <option value="Surat Keterangan Tidak Mampu">Surat Keterangan Tidak Mampu</option>
                                    <option value="Surat Keterangan Usaha">Surat Keterangan Usaha</option>
                                    <option value="Surat Keterangan Kematian">Surat Keterangan Kematian</option>
                                </select>
                            </div>

                            <div id="persyaratan_info"
                                class="alert alert-light border border-primary border-2 rounded-3 d-none">
                                <div class="d-flex align-items-center mb-3">
                                    <i class="fas fa-info-circle text-primary me-2"></i>
                                    <h6 class="alert-heading mb-0">Persyaratan yang dibutuhkan:</h6>
                                </div>
                                <ul class="persyaratan-list mb-0">
                                </ul>
                            </div>

                            <div class="mb-3">
                                <label for="keperluan" class="form-label">
                                    <i class="fas fa-pen text-primary me-2"></i>Keperluan
                                </label>
                                <textarea class="form-control" id="keperluan" name="keperluan" rows="3" required
                                    placeholder="Jelaskan keperluan Anda mengajukan surat ini..."></textarea>
                            </div>

                            <!-- Fields for Surat Keterangan Usaha -->
                            <div id="usaha_fields" class="d-none mb-4">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Informasi Usaha</strong>
                                </div>
                                <div class="mb-3">
                                    <label for="nama_usaha" class="form-label">
                                        <i class="fas fa-store text-primary me-2"></i>Nama Usaha
                                    </label>
                                    <input type="text" class="form-control" id="nama_usaha" name="nama_usaha"
                                        placeholder="Masukkan nama usaha Anda">
                                </div>
                                <div class="mb-3">
                                    <label for="jenis_usaha" class="form-label">
                                        <i class="fas fa-briefcase text-primary me-2"></i>Jenis Usaha
                                    </label>
                                    <input type="text" class="form-control" id="jenis_usaha" name="jenis_usaha"
                                        placeholder="Contoh: Warung Makan, Salon, dll">
                                </div>
                                <div class="mb-3">
                                    <label for="alamat_usaha" class="form-label">
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>Alamat Usaha
                                    </label>
                                    <textarea class="form-control" id="alamat_usaha" name="alamat_usaha" rows="2"
                                        placeholder="Masukkan alamat lengkap usaha Anda"></textarea>
                                </div>
                            </div>

                            <!-- Fields for Surat Keterangan Kematian -->
                            <div id="kematian_fields" class="d-none mb-4">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>Informasi Kematian</strong>
                                </div>
                                <div class="mb-3">
                                    <label for="tanggal_kematian" class="form-label">
                                        <i class="fas fa-calendar text-primary me-2"></i>Tanggal Kematian
                                    </label>
                                    <input type="date" class="form-control" id="tanggal_kematian"
                                        name="tanggal_kematian">
                                </div>
                                <div class="mb-3">
                                    <label for="sebab_kematian" class="form-label">
                                        <i class="fas fa-stethoscope text-primary me-2"></i>Sebab Kematian
                                    </label>
                                    <input type="text" class="form-control" id="sebab_kematian" name="sebab_kematian"
                                        placeholder="Contoh: Sakit jantung, Kecelakaan, dll">
                                </div>
                                <div class="mb-3">
                                    <label for="tempat_kematian" class="form-label">
                                        <i class="fas fa-hospital text-primary me-2"></i>Tempat Kematian
                                    </label>
                                    <input type="text" class="form-control" id="tempat_kematian" name="tempat_kematian"
                                        placeholder="Contoh: Rumah Sakit, Rumah, dll">
                                </div>
                            </div>

                            <!-- Form upload persyaratan -->
                            <div class="mb-3">
                                <label for="ktp" class="form-label">
                                    <i class="fas fa-id-card text-primary me-2"></i>KTP
                                </label>
                                <input type="file" class="form-control" id="ktp" name="ktp"
                                    accept=".pdf,.jpg,.jpeg,.png" required>
                                <small class="text-muted">Format: PDF, JPG, PNG (Max. 2MB)</small>
                            </div>

                            <div class="mb-3">
                                <label for="kk" class="form-label">
                                    <i class="fas fa-users text-primary me-2"></i>Kartu Keluarga
                                </label>
                                <input type="file" class="form-control" id="kk" name="kk" accept=".pdf,.jpg,.jpeg,.png"
                                    required>
                                <small class="text-muted">Format: PDF, JPG, PNG (Max. 2MB)</small>
                            </div>

                            <div class="mb-3">
                                <label for="surat_pengantar" class="form-label">
                                    <i class="fas fa-file-signature text-primary me-2"></i>Surat Pengantar RT/RW
                                </label>
                                <input type="file" class="form-control" id="surat_pengantar" name="surat_pengantar"
                                    accept=".pdf,.jpg,.jpeg,.png" required>
                                <small class="text-muted">Format: PDF, JPG, PNG (Max. 2MB)</small>
                            </div>

                            <div id="dokumen_tambahan_container" class="mb-4 d-none">
                                <label for="dokumen_tambahan" class="form-label">
                                    <i class="fas fa-file-alt text-primary me-2"></i>Dokumen Tambahan
                                </label>
                                <input type="file" class="form-control" id="dokumen_tambahan" name="dokumen_tambahan"
                                    accept=".pdf,.jpg,.jpeg,.png">
                                <small class="text-muted" id="dokumen_tambahan_desc"></small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="ajukan_surat" class="btn btn-primary">
                                    <i class="fas fa-paper-plane me-2"></i>Ajukan Surat
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="content-card card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <i class="fas fa-history fa-2x text-primary me-3"></i>
                            <h4 class="mb-0">Riwayat Pengajuan Surat</h4>
                        </div>

                        <!-- Filter Section -->
                        <div class="mb-4">
                            <form method="GET" action="<?php echo $_SERVER['PHP_SELF']; ?>" class="row g-3">
                                <div class="col-md-8">
                                    <select class="form-select" name="jenis_surat" onchange="this.form.submit()">
                                        <option value="">Semua Jenis Surat</option>
                                        <option value="Surat Keterangan Domisili" <?php echo $jenis_surat_filter === 'Surat Keterangan Domisili' ? 'selected' : ''; ?>>
                                            Surat Keterangan Domisili</option>
                                        <option value="Surat Keterangan Tidak Mampu" <?php echo $jenis_surat_filter === 'Surat Keterangan Tidak Mampu' ? 'selected' : ''; ?>>
                                            Surat Keterangan Tidak Mampu</option>
                                        <option value="Surat Keterangan Usaha" <?php echo $jenis_surat_filter === 'Surat Keterangan Usaha' ? 'selected' : ''; ?>>Surat Keterangan Usaha</option>
                                        <option value="Surat Keterangan Kematian" <?php echo $jenis_surat_filter === 'Surat Keterangan Kematian' ? 'selected' : ''; ?>>
                                            Surat Keterangan Kematian</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <?php if ($jenis_surat_filter): ?>
                                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-secondary w-100">
                                            <i class="fas fa-times me-1"></i> Reset Filter
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center">No</th>
                                        <th>Jenis Surat</th>
                                        <th>Tanggal Pengajuan</th>
                                        <th>Tanggal Selesai</th>
                                        <th class="text-center">Status</th>
                                        <th>Alasan Penolakan</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = $offset + 1;
                                    while ($surat = mysqli_fetch_assoc($result_surat)):
                                        ?>
                                        <tr>
                                            <td class="text-center"><?php echo $no++; ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-file-alt text-primary me-2"></i>
                                                    <?php echo $surat['jenis_surat']; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="fas fa-calendar-alt text-muted me-2"></i>
                                                <?php echo date('d/m/Y H:i', strtotime($surat['created_at'])); ?>
                                            </td>
                                            <td>
                                                <?php if ($surat['status'] == 'selesai' && $surat['updated_at']): ?>
                                                    <i class="fas fa-check-circle text-success me-2"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($surat['updated_at'])); ?>
                                                <?php elseif ($surat['status'] == 'ditolak' && $surat['updated_at']): ?>
                                                    <i class="fas fa-times-circle text-danger me-2"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($surat['updated_at'])); ?>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php
                                                $status_class = '';
                                                $status_icon = '';
                                                switch ($surat['status']) {
                                                    case 'pending':
                                                        $status_class = 'warning';
                                                        $status_icon = 'clock';
                                                        break;
                                                    case 'proses':
                                                        $status_class = 'info';
                                                        $status_icon = 'spinner';
                                                        break;
                                                    case 'selesai':
                                                        $status_class = 'success';
                                                        $status_icon = 'check-circle';
                                                        break;
                                                    case 'ditolak':
                                                        $status_class = 'danger';
                                                        $status_icon = 'times-circle';
                                                        break;
                                                }
                                                ?>
                                                <span class="badge bg-<?php echo $status_class; ?>">
                                                    <i class="fas fa-<?php echo $status_icon; ?> me-1"></i>
                                                    <?php echo ucfirst($surat['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($surat['status'] == 'ditolak' && !empty($surat['alasan_penolakan'])): ?>
                                                    <div class="text-danger small" style="max-width:260px; white-space:normal;">
                                                        <?php echo nl2br(htmlspecialchars($surat['alasan_penolakan'])); ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($surat['status'] == 'selesai'): ?>
                                                    <div class="d-flex flex-column gap-1 align-items-center">
                                                        <?php if ($surat['file_surat_selesai']): ?>
                                                            <a href="../uploads/surat/selesai/<?php echo $surat['file_surat_selesai']; ?>"
                                                                class="btn btn-xs btn-success" target="_blank"
                                                                style="font-size: 0.6rem; padding: 0.15rem 0.3rem;">
                                                                <i class="fas fa-download me-1"></i>Unduh
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="badge bg-success" style="font-size: 0.55rem;">Siap
                                                                Diambil</span>
                                                        <?php endif; ?>
                                                        <a href="lampiran-surat.php?id=<?php echo $surat['id']; ?>"
                                                            class="btn btn-xs btn-info"
                                                            style="font-size: 0.6rem; padding: 0.15rem 0.3rem; margin-top: 0.25rem;">
                                                            <i class="fas fa-eye"></i>Lihat Lampiran
                                                        </a>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                    <?php if (mysqli_num_rows($result_surat) == 0): ?>
                                        <tr>
                                            <td colspan="7" class="text-center">Belum ada pengajuan surat</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Modals for viewing attachments -->
                        <?php
                        // Reset result set pointer to loop through again for modals
                        mysqli_data_seek($result_surat, 0);
                        while ($surat = mysqli_fetch_assoc($result_surat)):
                            if ($surat['status'] == 'selesai'):
                                ?>
                                <div class="modal fade" id="modalLampiran<?php echo $surat['id']; ?>" tabindex="-1"
                                    aria-labelledby="modalLampiranLabel<?php echo $surat['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalLampiranLabel<?php echo $surat['id']; ?>">
                                                    <i class="fas fa-eye me-2"></i>Lampiran Persyaratan -
                                                    <?php echo $surat['jenis_surat']; ?>
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <?php if (!empty($surat['ktp'])): ?>
                                                        <div class="col-md-6">
                                                            <div class="card">
                                                                <div class="card-body text-center">
                                                                    <i class="fas fa-id-card fa-2x text-primary mb-2"></i>
                                                                    <h6 class="card-title">KTP</h6>
                                                                    <a href="../uploads/persyaratan/<?php echo $surat['ktp']; ?>"
                                                                        target="_blank" class="btn btn-sm btn-primary">
                                                                        <i class="fas fa-eye me-1"></i>Lihat File
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($surat['kk'])): ?>
                                                        <div class="col-md-6">
                                                            <div class="card">
                                                                <div class="card-body text-center">
                                                                    <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                                                    <h6 class="card-title">Kartu Keluarga</h6>
                                                                    <a href="../uploads/persyaratan/<?php echo $surat['kk']; ?>"
                                                                        target="_blank" class="btn btn-sm btn-primary">
                                                                        <i class="fas fa-eye me-1"></i>Lihat File
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($surat['surat_pengantar_rt'])): ?>
                                                        <div class="col-md-6">
                                                            <div class="card">
                                                                <div class="card-body text-center">
                                                                    <i class="fas fa-file-signature fa-2x text-primary mb-2"></i>
                                                                    <h6 class="card-title">Surat Pengantar RT/RW</h6>
                                                                    <a href="../uploads/persyaratan/<?php echo $surat['surat_pengantar_rt']; ?>"
                                                                        target="_blank" class="btn btn-sm btn-primary">
                                                                        <i class="fas fa-eye me-1"></i>Lihat File
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if (!empty($surat['dokumen_pendukung'])): ?>
                                                        <div class="col-md-6">
                                                            <div class="card">
                                                                <div class="card-body text-center">
                                                                    <i class="fas fa-file-alt fa-2x text-primary mb-2"></i>
                                                                    <h6 class="card-title">Dokumen Tambahan</h6>
                                                                    <a href="../uploads/persyaratan/<?php echo $surat['dokumen_pendukung']; ?>"
                                                                        target="_blank" class="btn btn-sm btn-primary">
                                                                        <i class="fas fa-eye me-1"></i>Lihat File
                                                                    </a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            endif;
                        endwhile;
                        ?>

                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                            <nav aria-label="Page navigation" class="mt-4">
                                <ul class="pagination justify-content-center mb-0">
                                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                        <a class="page-link"
                                            href="?page=<?php echo $page - 1; ?>&jenis_surat=<?php echo urlencode($jenis_surat_filter); ?>">Previous</a>
                                    </li>
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?php echo $page == $i ? 'active' : ''; ?>">
                                            <a class="page-link"
                                                href="?page=<?php echo $i; ?>&jenis_surat=<?php echo urlencode($jenis_surat_filter); ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                        <a class="page-link"
                                            href="?page=<?php echo $page + 1; ?>&jenis_surat=<?php echo urlencode($jenis_surat_filter); ?>">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        <?php endif; ?>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script>
        document.getElementById('jenis_surat').addEventListener('change', function () {
            const jenisSurat = this.value;
            const persyaratanInfo = document.getElementById('persyaratan_info');
            const persyaratanList = document.querySelector('.persyaratan-list');
            const dokumenTambahanContainer = document.getElementById('dokumen_tambahan_container');
            const dokumenTambahanDesc = document.getElementById('dokumen_tambahan_desc');
            const dokumenTambahanInput = document.getElementById('dokumen_tambahan');
            const usahaFields = document.getElementById('usaha_fields');
            const kematianFields = document.getElementById('kematian_fields');

            // Reset form
            persyaratanList.innerHTML = '';
            dokumenTambahanContainer.classList.add('d-none');
            dokumenTambahanInput.required = false;
            usahaFields.classList.add('d-none');
            kematianFields.classList.add('d-none');

            // Tampilkan persyaratan sesuai jenis surat
            if (jenisSurat) {
                const persyaratan = <?php echo json_encode($persyaratan_surat); ?>[jenisSurat];
                if (persyaratan) {
                    persyaratanInfo.classList.remove('d-none');
                    persyaratan.forEach(syarat => {
                        const li = document.createElement('li');
                        li.textContent = syarat;
                        persyaratanList.appendChild(li);
                    });

                    // Tampilkan field dokumen tambahan sesuai jenis surat
                    switch (jenisSurat) {
                        case 'Surat Keterangan Tidak Mampu':
                            dokumenTambahanContainer.classList.remove('d-none');
                            dokumenTambahanDesc.textContent = 'Upload Surat Pernyataan Tidak Mampu';
                            dokumenTambahanInput.required = true;
                            break;
                        case 'Surat Keterangan Usaha':
                            dokumenTambahanContainer.classList.remove('d-none');
                            dokumenTambahanDesc.textContent = 'Upload Foto Usaha dan Surat Pernyataan Kepemilikan Usaha';
                            dokumenTambahanInput.required = true;
                            usahaFields.classList.remove('d-none');
                            break;
                        case 'Surat Keterangan Kematian':
                            dokumenTambahanContainer.classList.remove('d-none');
                            dokumenTambahanDesc.textContent = 'Upload Surat Keterangan dari Rumah Sakit/Dokter (jika ada)';
                            dokumenTambahanInput.required = false;
                            kematianFields.classList.remove('d-none');
                            break;
                    }
                }
            } else {
                persyaratanInfo.classList.add('d-none');
            }
        });
    </script>
    <?php include __DIR__ . '/../components/logout_modal.php'; ?>
</body>

</html>