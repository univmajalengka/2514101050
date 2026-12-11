<?php
include("koneksi.php");

// halaman ini hanya boleh diakses lewat tombol Daftar
if (!isset($_POST['daftar'])) {
    die("Akses dilarang...");
}

// ambil data dari formulir
$nama    = trim($_POST['nama'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
$jk      = $_POST['jenis_kelamin'] ?? '';
$agama   = $_POST['agama'] ?? '';
$sekolah = trim($_POST['sekolah_asal'] ?? '');

$jk_valid    = ['laki-laki', 'perempuan'];
$agama_valid = ['Islam', 'Kristen', 'Hindu', 'Budha', 'Atheis'];

// cek semua kolom terisi dan nilainya sesuai pilihan
if ($nama === '' || $alamat === '' || $sekolah === ''
    || !in_array($jk, $jk_valid, true)
    || !in_array($agama, $agama_valid, true)) {
    header('Location: form-daftar.php?status=kosong');
    exit;
}

// cek panjang data sesuai ukuran kolom di tabel
if (mb_strlen($nama) > 64 || mb_strlen($alamat) > 255 || mb_strlen($sekolah) > 64) {
    header('Location: form-daftar.php?status=panjang');
    exit;
}

try {
    $sql  = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal)
             VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($db, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);
    mysqli_stmt_execute($stmt);

    // kalau berhasil, alihkan ke index.php dengan status=sukses
    header('Location: index.php?status=sukses');
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());

    // kalau gagal, alihkan ke index.php dengan status=gagal
    header('Location: index.php?status=gagal');
}
exit;