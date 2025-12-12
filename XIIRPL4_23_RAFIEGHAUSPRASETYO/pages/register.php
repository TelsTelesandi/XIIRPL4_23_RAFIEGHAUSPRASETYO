<?php
session_start();
require_once '../config/database.php';

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $agama = mysqli_real_escape_string($conn, $_POST['agama']);
    $pekerjaan = mysqli_real_escape_string($conn, $_POST['pekerjaan']);
    $nik = mysqli_real_escape_string($conn, $_POST['nik']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // Cek apakah username sudah ada
    $check_username = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check_username) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        // Cek apakah NIK sudah terdaftar
        $check_nik = mysqli_query($conn, "SELECT * FROM users WHERE nik = '$nik'");
        if (mysqli_num_rows($check_nik) > 0) {
            $error = "NIK sudah terdaftar!";
        } else {
            $query = "INSERT INTO users (
                        username, password, nama_lengkap, 
                        tempat_lahir, tanggal_lahir, jenis_kelamin,
                        agama, pekerjaan, nik, 
                        email, no_hp, alamat, role
                    ) VALUES (
                        '$username', '$password', '$nama_lengkap',
                        '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin',
                        '$agama', '$pekerjaan', '$nik',
                        '$email', '$no_hp', '$alamat', 'user'
                    )";

            if (mysqli_query($conn, $query)) {
                $_SESSION['success'] = "Registrasi berhasil! Silahkan login.";
                header("Location: login.php");
                exit();
            } else {
                $error = "Terjadi kesalahan! Silahkan coba lagi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Desa Sumberjaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../assets/css/style.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        .register-container {
            animation: slideUp 0.5s ease;
        }

        .register-card {
            background: white;
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .register-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .register-header {
            background: linear-gradient(45deg, #1a73e8, #34a853);
            padding: 2rem;
            text-align: center;
            color: white;
            border-radius: 20px 20px 0 0;
        }

        .register-header i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .register-body {
            padding: 2rem;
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
            border-color: #1a73e8;
            box-shadow: 0 0 0 0.2rem rgba(26, 115, 232, 0.1);
        }

        .input-group-text {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            background: #f8f9fa;
        }

        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 0.5rem;
        }

        .btn-register {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            background: linear-gradient(45deg, #1a73e8, #34a853);
            border: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(26, 115, 232, 0.4);
        }

        .link-custom {
            color: #1a73e8;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .link-custom:hover {
            color: #34a853;
        }

        .section-title {
            color: #1a73e8;
            font-weight: 600;
            margin: 1.5rem 0 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e9ecef;
        }

        @keyframes slideUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .form-icon {
            color: #1a73e8;
            margin-right: 0.5rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="register-container">
                    <div class="register-card">
                        <div class="register-header">
                            <i class="fas fa-user-plus mb-3"></i>
                            <h3 class="mb-0">Registrasi Akun</h3>
                            <p class="mb-0">Silakan lengkapi data diri Anda</p>
                        </div>
                        <div class="register-body">
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger d-flex align-items-center">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <?php echo $error; ?>
                                </div>
                            <?php endif; ?>
                            <form method="POST" action="">
                                <h5 class="section-title"><i class="fas fa-lock form-icon"></i>Informasi Akun</h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label">Username</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                                            <input type="text" class="form-control" id="username" name="username"
                                                placeholder="Masukkan username" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-key text-muted"></i></span>
                                            <input type="password" class="form-control" id="password" name="password"
                                                placeholder="Masukkan password" required>
                                        </div>
                                    </div>
                                </div>
                                <h5 class="section-title"><i class="fas fa-user form-icon"></i>Data Diri</h5>
                                <div class="mb-3">
                                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-id-card text-muted"></i></span>
                                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                                            placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="fas fa-map-marker-alt text-muted"></i></span>
                                            <input type="text" class="form-control" id="tempat_lahir"
                                                name="tempat_lahir" placeholder="Masukkan tempat lahir" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i
                                                    class="fas fa-calendar-alt text-muted"></i></span>
                                            <input type="date" class="form-control" id="tanggal_lahir"
                                                name="tanggal_lahir" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                        <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="agama" class="form-label">Agama</label>
                                        <select class="form-select" id="agama" name="agama" required>
                                            <option value="">Pilih Agama</option>
                                            <option value="Islam">Islam</option>
                                            <option value="Kristen">Kristen</option>
                                            <option value="Katolik">Katolik</option>
                                            <option value="Hindu">Hindu</option>
                                            <option value="Buddha">Buddha</option>
                                            <option value="Konghucu">Konghucu</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="pekerjaan" class="form-label">Pekerjaan</label>
                                    <input type="text" class="form-control" id="pekerjaan" name="pekerjaan" required>
                                </div>
                                <div class="mb-3">
                                    <label for="nik" class="form-label">NIK</label>
                                    <input type="text" class="form-control" id="nik" name="nik" required
                                        pattern="[0-9]{16}" title="NIK harus 16 digit angka">
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="no_hp" class="form-label">No. HP</label>
                                        <input type="tel" class="form-control" id="no_hp" name="no_hp" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3"
                                        required></textarea>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" name="register" class="btn btn-primary">Daftar</button>
                                </div>
                            </form>
                            <div class="text-center mt-3">
                                <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
                                <a href="../index.php">Kembali ke Beranda</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            // Set batas tanggal lahir
            var today = new Date();
            var minDate = new Date(today.getFullYear() - 100, today.getMonth(), today.getDate());
            var maxDate = new Date(today.getFullYear() - 17, today.getMonth(), today.getDate());

            document.getElementById('tanggal_lahir').setAttribute('max', maxDate.toISOString().split('T')[0]);
            document.getElementById('tanggal_lahir').setAttribute('min', minDate.toISOString().split('T')[0]);

            // Validasi nomor HP
            document.getElementById('no_hp').addEventListener('input', function (e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });

            // Validasi NIK
            document.getElementById('nik').addEventListener('input', function (e) {
                this.value = this.value.replace(/[^0-9]/g, '');
                if (this.value.length > 16) {
                    this.value = this.value.slice(0, 16);
                }
            });
        </script>
</body>

</html>