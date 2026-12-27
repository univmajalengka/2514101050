<?php
// admin/auth.php — dipakai semua halaman admin (koneksi, fungsi, dan cek login)
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../fungsi.php';

// Apakah sudah ada akun admin di database?
function admin_terdaftar($koneksi) {
    $baris = $koneksi->query("SELECT COUNT(*) AS jumlah FROM admin")->fetch_assoc();
    return (int)$baris['jumlah'] > 0;
}

// Pasang di setiap halaman admin (kecuali login dan pasang)
function wajib_login($koneksi) {
    if (!admin_terdaftar($koneksi)) {
        header('Location: pasang.php');
        exit;
    }
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}