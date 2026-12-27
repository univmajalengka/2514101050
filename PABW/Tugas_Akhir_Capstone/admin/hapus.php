<?php
require __DIR__ . '/auth.php';
wajib_login($koneksi);

// Hapus hanya lewat POST (dari tombol Hapus di daftar, setelah konfirmasi)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        header("Location: index.php?info=sesi");
        exit;
    }

    $id = (int)($_POST['id'] ?? 0);
    $stmt = $koneksi->prepare("DELETE FROM pemesanan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php?info=dihapus");
    exit;
}

header("Location: index.php");
exit;