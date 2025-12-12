<?php
session_start();
require_once '../config/database.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$is_edit = $id > 0;

// Jika form di-submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $errors = [];

    // Validasi
    if (empty($judul))
        $errors[] = "Judul tidak boleh kosong!";
    if (empty($kategori))
        $errors[] = "Kategori tidak boleh kosong!";
    if (empty($isi))
        $errors[] = "Isi berita tidak boleh kosong!";

    // Proses upload gambar jika ada
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['gambar']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);

        if (!in_array(strtolower($filetype), $allowed)) {
            $errors[] = 'Format file tidak diizinkan. Gunakan: ' . implode(', ', $allowed);
        } else {
            // Generate unique filename
            $new_filename = uniqid() . '.' . $filetype;
            $upload_path = "../uploads/berita/" . $new_filename;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                $gambar = $new_filename;

                // Jika edit dan ada gambar lama, hapus file lama
                if ($is_edit) {
                    $query = "SELECT gambar FROM berita WHERE id = $id";
                    $result = mysqli_query($conn, $query);
                    $old_image = mysqli_fetch_assoc($result)['gambar'];
                    if ($old_image && file_exists("../uploads/berita/" . $old_image)) {
                        unlink("../uploads/berita/" . $old_image);
                    }
                }
            } else {
                $errors[] = 'Gagal mengupload file!';
            }
        }
    }

    if (empty($errors)) {
        if ($is_edit) {
            $sql = "UPDATE berita SET 
                    judul = ?, 
                    kategori = ?, 
                    isi = ?";

            // Tambahkan update gambar jika ada upload baru
            if ($gambar) {
                $sql .= ", gambar = ?";
            }

            $sql .= " WHERE id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            if ($gambar) {
                mysqli_stmt_bind_param($stmt, "ssssi", $judul, $kategori, $isi, $gambar, $id);
            } else {
                mysqli_stmt_bind_param($stmt, "sssi", $judul, $kategori, $isi, $id);
            }

        } else {
            $sql = "INSERT INTO berita (judul, kategori, isi, gambar) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ssss", $judul, $kategori, $isi, $gambar);
        }

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = $is_edit ? "Berita berhasil diperbarui!" : "Berita berhasil ditambahkan!";
            header("Location: berita.php");
            exit();
        } else {
            $errors[] = "Gagal menyimpan data!";
        }
    }
}

// Jika mode edit, ambil data berita
if ($is_edit) {
    $query = "SELECT * FROM berita WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $berita = mysqli_fetch_assoc($result);

    if (!$berita) {
        header("Location: berita.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Berita - Admin Desa Sumberjaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a73e8;
            --secondary-color: #34a853;
            --sidebar-width: 250px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: linear-gradient(135deg, #1a73e8 0%, #34a853 100%);
            padding: 1rem;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 1.5rem 1rem;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .nav-link.active {
            color: white !important;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .1);
            margin-bottom: 20px;
        }

        .card-body {
            padding: 25px;
        }

        .form-control {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 8px 12px;
        }

        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, .25);
        }

        .btn {
            padding: 8px 20px;
            border-radius: 5px;
        }

        .btn-primary {
            background-color: #3498db;
            border-color: #3498db;
        }

        .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <a href="index.php" class="sidebar-brand">
                        <i class="fas fa-landmark me-2"></i>
                        Admin Panel
                    </a>
                    <p class="text-white-50 mb-0">Desa Sumberjaya</p>
                </div>
                <ul class="nav flex-column mt-4">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-chart-line"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="users.php">
                            <i class="fas fa-users"></i>
                            Manajemen User
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="surat.php">
                            <i class="fas fa-envelope"></i>
                            Layanan Surat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pengaduan.php">
                            <i class="fas fa-comments"></i>
                            Pengaduan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="berita.php">
                            <i class="fas fa-newspaper"></i>
                            Berita
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="galeri.php">
                            <i class="fas fa-images"></i>
                            Galeri
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link" href="../pages/logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <main class="main-content">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0"><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Berita</h1>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Berita</label>
                                <input type="text" class="form-control" id="judul" name="judul"
                                    value="<?php echo $is_edit ? htmlspecialchars($berita['judul']) : ''; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                <input type="text" class="form-control" id="kategori" name="kategori"
                                    value="<?php echo $is_edit ? htmlspecialchars($berita['kategori']) : ''; ?>"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar</label>
                                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                                <?php if ($is_edit && $berita['gambar']): ?>
                                    <div class="mt-2">
                                        <img src="../uploads/berita/<?php echo $berita['gambar']; ?>" alt="Current image"
                                            style="max-width: 200px;">
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="isi" class="form-label">Isi Berita</label>
                                <textarea class="form-control" id="isi" name="isi" rows="10"
                                    required><?php echo $is_edit ? htmlspecialchars($berita['isi']) : ''; ?></textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="berita.php" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">
                                    <?php echo $is_edit ? 'Update' : 'Simpan'; ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>