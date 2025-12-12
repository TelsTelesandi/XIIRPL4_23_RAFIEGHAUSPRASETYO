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
