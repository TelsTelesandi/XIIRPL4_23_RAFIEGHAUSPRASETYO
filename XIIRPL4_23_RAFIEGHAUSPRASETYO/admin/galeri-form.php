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
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $errors = [];

    // Validasi
    if (empty($judul))
        $errors[] = "Judul tidak boleh kosong!";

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
            $upload_path = "../uploads/galeri/" . $new_filename;

            if (move_uploaded_file($_FILES['gambar']['tmp_name'], $upload_path)) {
                $gambar = $new_filename;

                // Jika edit dan ada gambar lama, hapus file lama
                if ($is_edit) {
                    $query = "SELECT gambar FROM galeri WHERE id = $id";
                    $result = mysqli_query($conn, $query);
                    $old_image = mysqli_fetch_assoc($result)['gambar'];
                    if ($old_image && file_exists("../uploads/galeri/" . $old_image)) {
                        unlink("../uploads/galeri/" . $old_image);
                    }
                }
            } else {
                $errors[] = 'Gagal mengupload file!';
            }
        }
    } elseif (!$is_edit) {
        $errors[] = 'Gambar harus diupload!';
    }

    if (empty($errors)) {
        if ($is_edit) {
            $sql = "UPDATE galeri SET 
                    judul = ?, 
                    deskripsi = ?";

            // Tambahkan update gambar jika ada upload baru
            if ($gambar) {
                $sql .= ", gambar = ?";
            }

            $sql .= " WHERE id = ?";

            $stmt = mysqli_prepare($conn, $sql);

            if ($gambar) {
                mysqli_stmt_bind_param($stmt, "sssi", $judul, $deskripsi, $gambar, $id);
            } else {
                mysqli_stmt_bind_param($stmt, "ssi", $judul, $deskripsi, $id);
            }

        } else {
            $sql = "INSERT INTO galeri (judul, deskripsi, gambar) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $judul, $deskripsi, $gambar);
        }

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = $is_edit ? "Foto berhasil diperbarui!" : "Foto berhasil ditambahkan!";
            header("Location: galeri.php");
            exit();
        } else {
            $errors[] = "Gagal menyimpan data!";
        }
    }
}

// Jika mode edit, ambil data galeri
if ($is_edit) {
    $query = "SELECT * FROM galeri WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $galeri = mysqli_fetch_assoc($result);

    if (!$galeri) {
        header("Location: galeri.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Foto - Admin Desa Sumberjaya</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a73e8;
            --secondary-color: #34a853;
            --sidebar-width: 250px;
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
            background-color: #f8f9fa;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        .form-control {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 8px 12px;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(26, 115, 232, .25);
        }

        .upload-area {
            border: 2px dashed #ddd;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            background: white;
            cursor: pointer;
            transition: border-color 0.3s ease;
        }

        .upload-area:hover {
            border-color: var(--primary-color);
        }

        .preview-image {
            max-height: 300px;
            border-radius: 10px;
            margin-top: 1rem;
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
                        <a class="nav-link" href="berita.php">
                            <i class="fas fa-newspaper"></i>
                            Berita
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="galeri.php">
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
                    <div>
                        <h1 class="h3 mb-0"><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Foto</h1>
                        <p class="text-muted">Kelola foto untuk galeri desa</p>
                    </div>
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
                                <label for="judul" class="form-label">Judul Foto</label>
                                <input type="text" class="form-control" id="judul" name="judul"
                                    value="<?php echo $is_edit ? htmlspecialchars($galeri['judul']) : ''; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi"
                                    rows="4"><?php echo $is_edit ? htmlspecialchars($galeri['deskripsi']) : ''; ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Gambar</label>
                                <div class="upload-area" onclick="document.getElementById('gambar').click()">
                                    <?php if ($is_edit && $galeri['gambar']): ?>
                                        <img src="../uploads/galeri/<?php echo $galeri['gambar']; ?>" alt="Current image"
                                            class="preview-image mb-3">
                                        <p class="mb-0">Klik untuk mengubah gambar</p>
                                    <?php else: ?>
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <p class="mb-0">Klik atau seret foto ke sini</p>
                                    <?php endif; ?>
                                    <input type="file" id="gambar" name="gambar" accept="image/*" style="display: none"
                                        <?php echo !$is_edit ? 'required' : ''; ?>>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="galeri.php" class="btn btn-secondary">Kembali</a>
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
    <script>
        // Preview image before upload
        document.getElementById('gambar').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                const uploadArea = document.querySelector('.upload-area');

                reader.onload = function (e) {
                    uploadArea.innerHTML = `
                        <img src="${e.target.result}" class="preview-image mb-3">
                        <p class="mb-0">${file.name}</p>
                    `;
                }

                reader.readAsDataURL(file);
            }
        });

        // Drag and drop
        const uploadArea = document.querySelector('.upload-area');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight(e) {
            uploadArea.classList.add('border-primary');
        }

        function unhighlight(e) {
            uploadArea.classList.remove('border-primary');
        }

        uploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            document.getElementById('gambar').files = files;

            const file = files[0];
            if (file) {
                const reader = new FileReader();

                reader.onload = function (e) {
                    uploadArea.innerHTML = `
                        <img src="${e.target.result}" class="preview-image mb-3">
                        <p class="mb-0">${file.name}</p>
                    `;
                }

                reader.readAsDataURL(file);
            }
        }
    </script>
</body>

</html>