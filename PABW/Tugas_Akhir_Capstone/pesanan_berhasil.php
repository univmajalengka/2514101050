<?php
require 'koneksi.php';
require 'fungsi.php';

// Hanya menampilkan pesanan yang baru dibuat di sesi ini (tidak bisa diintip lewat nomor id)
$id = (int)($_SESSION['pesanan_terakhir'] ?? 0);
if ($id === 0) {
    header("Location: index.php");
    exit;
}

$stmt = $koneksi->prepare("SELECT p.*, w.nama_paket FROM pemesanan p JOIN paket_wisata w ON p.id_paket = w.id WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();
if (!$r) {
    header("Location: index.php");
    exit;
}

$judul_halaman = "Pesanan Tersimpan";
include 'header.php';
?>

<main class="max-w-2xl mx-auto px-5 py-10">
  <div class="rounded-lg border border-hijau-500 bg-green-50 p-5">
    <p class="font-bold text-hijau-700">Pesanan sudah tersimpan</p>
    <p class="mt-1 font-serif text-3xl font-bold"><?= e(kode_pesanan($r['id'])) ?></p>
    <p class="mt-1 text-sm text-stone-600">Simpan kode ini. Status pesanan saat ini: <strong><?= e($r['status']) ?></strong>.</p>
  </div>

  <dl class="mt-6 divide-y divide-stone-200 rounded-lg border border-stone-300 bg-white text-sm">
    <div class="flex justify-between gap-4 p-4"><dt class="text-stone-500">Atas nama</dt><dd class="text-right font-bold"><?= e($r['nama_pemesan']) ?> · <?= e($r['no_hp']) ?></dd></div>
    <div class="flex justify-between gap-4 p-4"><dt class="text-stone-500">Paket</dt><dd class="text-right font-bold"><?= e($r['nama_paket']) ?></dd></div>
    <div class="flex justify-between gap-4 p-4"><dt class="text-stone-500">Berangkat</dt><dd class="text-right font-bold"><?= e(date('d-m-Y', strtotime($r['tanggal_berangkat']))) ?></dd></div>
    <div class="flex justify-between gap-4 p-4"><dt class="text-stone-500">Waktu &amp; peserta</dt><dd class="text-right font-bold"><?= (int)$r['lama_hari'] ?> hari × <?= (int)$r['jumlah_peserta'] ?> orang</dd></div>
    <div class="flex justify-between gap-4 p-4"><dt class="text-stone-500">Layanan</dt><dd class="text-right font-bold"><?= e(implode(', ', daftar_layanan($r))) ?></dd></div>
    <?php if ($r['catatan'] !== ''): ?>
    <div class="flex justify-between gap-4 p-4"><dt class="text-stone-500">Catatan</dt><dd class="text-right"><?= e($r['catatan']) ?></dd></div>
    <?php endif; ?>
    <div class="flex justify-between gap-4 p-4"><dt class="text-stone-500">Harga paket perjalanan</dt><dd class="text-right font-bold"><?= e(rupiah($r['harga_paket'])) ?> <span class="font-normal text-stone-500">/ orang / hari</span></dd></div>
    <div class="flex justify-between gap-4 bg-kertas2 p-4"><dt class="font-bold">Jumlah tagihan</dt><dd class="text-right text-lg font-bold text-hijau-700"><?= e(rupiah($r['total_tagihan'])) ?></dd></div>
  </dl>

  <div class="mt-6 flex flex-wrap gap-3">
    <a href="pemesanan.php" class="rounded-md bg-hijau-500 px-5 py-2 font-bold text-white transition-colors hover:bg-hijau-600">Pesan paket lain</a>
    <a href="index.php" class="rounded-md border border-stone-400 px-5 py-2 font-bold transition-colors hover:bg-arang-900 hover:text-white">Kembali ke beranda</a>
  </div>
</main>

<?php include 'footer.php'; ?>