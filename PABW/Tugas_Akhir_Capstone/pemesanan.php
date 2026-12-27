<?php
require 'koneksi.php';
require 'fungsi.php';

$paket_list = $koneksi->query("SELECT id, nama_paket, kategori, cocok_untuk, gambar FROM paket_wisata ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$layanan    = ambil_layanan($koneksi);

$error = [];
$data = [
    'nama_pemesan' => '', 'no_hp' => '',
    'id_paket' => (int)($_GET['paket'] ?? 0),      // paket terpilih dari tombol "Pesan paket ini"
    'tanggal_berangkat' => '', 'lama_hari' => '', 'jumlah_peserta' => '', 'catatan' => '',
    'penginapan' => 0, 'transportasi' => 0, 'makanan' => 0,
    'harga_paket' => 0, 'total_tagihan' => 0,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    list($error, $data) = validasi_pesanan($_POST, $koneksi, $layanan, true);

    if (!csrf_valid()) {
        $error['umum'] = 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
    }

    if (empty($error)) {
        $lama    = (int)$data['lama_hari'];
        $peserta = (int)$data['jumlah_peserta'];

        $sql = "INSERT INTO pemesanan
                (nama_pemesan, no_hp, id_paket, tanggal_berangkat, lama_hari, jumlah_peserta,
                 penginapan, transportasi, makanan, harga_paket, total_tagihan, catatan)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("ssisiiiiiiis",
            $data['nama_pemesan'], $data['no_hp'], $data['id_paket'], $data['tanggal_berangkat'],
            $lama, $peserta, $data['penginapan'], $data['transportasi'], $data['makanan'],
            $data['harga_paket'], $data['total_tagihan'], $data['catatan']);
        $stmt->execute();

        $_SESSION['pesanan_terakhir'] = $koneksi->insert_id;
        header("Location: pesanan_berhasil.php");
        exit;
    }
}

$judul_halaman = "Pesan Paket Kunjungan";
$aksi          = "pemesanan.php";
$teks_tombol   = "Kirim Pesanan";
$link_batal    = "index.php#paket";
$min_tanggal   = date('Y-m-d');
$skrip_halaman = "pesan.js";

include 'header.php';
?>

<main class="max-w-5xl mx-auto px-5 py-10">
  <h1 class="font-serif text-3xl md:text-4xl font-bold">Pesan paket kunjungan</h1>
  <p class="mt-2 max-w-2xl text-stone-600">Pilih paket, atur rencana perjalanan, lalu lihat perkiraan biayanya langsung di ringkasan.</p>
  <div class="mt-8">
    <?php include 'form_pesanan.php'; ?>
  </div>
</main>

<script src="pesan.js"></script>

<?php include 'footer.php'; ?>