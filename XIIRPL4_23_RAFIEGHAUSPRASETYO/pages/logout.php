<?php
session_start();

// Jika form dikirim lewat POST, proses konfirmasi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	// Jika user menekan tombol konfirmasi
	if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
		// Hapus session dan redirect ke beranda
		session_unset();
		session_destroy();
		header('Location: ../index.php');
		exit();
	}
	// Jika batal, kembalikan ke halaman sebelumnya atau beranda
	$back = isset($_POST['back']) && !empty($_POST['back']) ? $_POST['back'] : '../index.php';
	header('Location: ' . $back);
	exit();
}

// Jika bukan POST tampilkan halaman konfirmasi
$backUrl = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';
?>
<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Konfirmasi Logout - Desa Sumberjaya</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
	<div class="container py-5">
		<div class="row justify-content-center">
			<div class="col-md-6">
				<div class="card shadow-sm">
					<div class="card-body text-center">
						<h4 class="card-title mb-3">Anda yakin ingin logout?</h4>
						<p class="text-muted">Jika Anda logout, sesi Anda akan berakhir dan Anda akan diarahkan ke
							halaman beranda.</p>
						<form method="post" class="d-inline">
							<input type="hidden" name="confirm" value="yes">
							<input type="hidden" name="back" value="<?= htmlspecialchars($backUrl) ?>">
							<button type="submit" class="btn btn-danger me-2"><i class="fas fa-sign-out-alt me-1"></i>
								Logout</button>
						</form>
						<a href="<?= htmlspecialchars($backUrl) ?>" class="btn btn-secondary"><i
								class="fas fa-times me-1"></i> Batal</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>