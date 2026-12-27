<?php
require __DIR__ . '/auth.php';
wajib_login($koneksi);

// Ambil pesanan yang akan diedit
$id = (int)($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM pemesanan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$pesanan = $stmt->get_result()->fetch_assoc();

if (!$pesanan) {
    header("Location: index.php");
    exit;
}

$paket_list = $koneksi->query("SELECT id, nama_paket, kategori, cocok_untuk, gambar FROM paket_wisata ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$layanan    = ambil_layanan($koneksi);

$error = [];
$data  = $pesanan;                       // isi form awal = data lama

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    list($error, $data) = validasi_pesanan($_POST, $koneksi, $layanan, false);

    $data['status'] = ambil_teks($_POST, 'status');
    if (!in_array($data['status'], STATUS_PESANAN, true)) {
        $error['status'] = 'Status tidak valid.';
    }
    if (!csrf_valid()) {
        $error['umum'] = 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
    }

    if (empty($error)) {
        $lama    = (int)$data['lama_hari'];
        $peserta = (int)$data['jumlah_peserta'];

        $sql = "UPDATE pemesanan SET
                  nama_pemesan = ?, no_hp = ?, id_paket = ?, tanggal_berangkat = ?,
                  lama_hari = ?, jumlah_peserta = ?, penginapan = ?, transportasi = ?,
                  makanan = ?, harga_paket = ?, total_tagihan = ?, catatan = ?, status = ?
                WHERE id = ?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("ssisiiiiiiissi",
            $data['nama_pemesan'], $data['no_hp'], $data['id_paket'], $data['tanggal_berangkat'],
            $lama, $peserta, $data['penginapan'], $data['transportasi'], $data['makanan'],
            $data['harga_paket'], $data['total_tagihan'], $data['catatan'], $data['status'], $id);
        $stmt->execute();

        header("Location: index.php?info=diperbarui");
        exit;
    }
}

$judul_halaman = "Edit Pesanan";
$mode_admin    = true;
$aksi          = "edit.php?id=" . $id;
$teks_tombol   = "Simpan Perubahan";
$link_batal    = "index.php";
$min_tanggal   = '';
$skrip_halaman = "../pesan.js";

include __DIR__ . '/atas.php';
?>

<main class="mx-auto max-w-5xl px-5 py-8">
  <h1 class="font-serif text-3xl font-bold">Edit pesanan <?= e(kode_pesanan($id)) ?></h1>
  <p class="text-stone-600">Ubah data pesanan, lalu simpan. Tagihan dihitung ulang otomatis dengan tarif saat ini.</p>

  <div class="mt-8">
    <?php include __DIR__ . '/../form_pesanan.php'; ?>
  </div>
</main>

<?php include __DIR__ . '/bawah.php'; ?>