<?php
// fungsi.php — fungsi bantu yang dipakai bersama

const STATUS_PESANAN = ['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'];

// Menampilkan teks ke HTML dengan aman
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// 250000 -> Rp250.000
function rupiah($angka) {
    return 'Rp' . number_format((int)$angka, 0, ',', '.');
}

function ambil_teks($input, $kunci) {
    return (isset($input[$kunci]) && is_string($input[$kunci])) ? trim($input[$kunci]) : '';
}

// 4 -> GJ-0004
function kode_pesanan($id) {
    return 'GJ-' . str_pad((int)$id, 4, '0', STR_PAD_LEFT);
}

// Nama layanan yang dipilih pada satu baris pesanan
function daftar_layanan($baris) {
    $hasil = [];
    if (!empty($baris['penginapan']))   $hasil[] = 'Penginapan';
    if (!empty($baris['transportasi'])) $hasil[] = 'Transportasi';
    if (!empty($baris['makanan']))      $hasil[] = 'Makanan';
    return $hasil;
}

function kelas_status($status) {
    $peta = [
        'Menunggu'     => 'bg-amber-100 text-amber-800',
        'Dikonfirmasi' => 'bg-green-100 text-green-800',
        'Selesai'      => 'bg-stone-200 text-stone-700',
        'Dibatalkan'   => 'bg-red-100 text-red-800',
    ];
    return $peta[$status] ?? 'bg-stone-200 text-stone-700';
}

// Kelas input; garis jadi merah kalau kolom itu punya error
function kelas_input($error, $kunci) {
    $garis = isset($error[$kunci]) ? 'border-red-400' : 'border-stone-300';
    return "mt-1 w-full rounded-md border $garis bg-white px-3 py-2 focus:border-hijau-500 focus:outline-none focus:ring-1 focus:ring-hijau-500";
}

function pesan_error($error, $kunci) {
    return isset($error[$kunci]) ? '<p class="mt-1 text-sm text-red-600">' . e($error[$kunci]) . '</p>' : '';
}

// ---------- Token CSRF (melindungi form dari pengiriman palsu) ----------
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_input() {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid() {
    return isset($_POST['csrf'], $_SESSION['csrf'])
        && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

// ---------- Tarif layanan (dari tabel layanan) ----------
// Hasil: ['penginapan' => ['kode'=>..., 'nama'=>..., 'keterangan'=>..., 'tarif'=>150000], ...]
function ambil_layanan($koneksi) {
    $hasil = [];
    $res = $koneksi->query("SELECT kode, nama, keterangan, tarif FROM layanan ORDER BY id");
    while ($baris = $res->fetch_assoc()) {
        $baris['tarif'] = (int)$baris['tarif'];
        $hasil[$baris['kode']] = $baris;
    }
    return $hasil;
}

// Harga paket perjalanan = jumlah tarif layanan yang dipilih
// $pilihan berisi kunci penginapan/transportasi/makanan bernilai 0 atau 1
function hitung_harga_paket($pilihan, $layanan) {
    $harga = 0;
    foreach ($layanan as $kode => $l) {
        if (!empty($pilihan[$kode])) {
            $harga += $l['tarif'];
        }
    }
    return $harga;
}

// Jumlah tagihan = lama perjalanan (hari) x jumlah peserta x harga paket perjalanan
function hitung_total($hari, $peserta, $harga_paket) {
    return $hari * $peserta * $harga_paket;
}

// Validasi form pemesanan. Mengembalikan [daftar_error, data_bersih].
// $wajib_mendatang = true untuk pesanan baru (tanggal tidak boleh sebelum hari ini)
function validasi_pesanan($input, $koneksi, $layanan, $wajib_mendatang) {
    $dipilih = (isset($input['layanan']) && is_array($input['layanan'])) ? $input['layanan'] : [];

    $data = [
        'nama_pemesan'      => ambil_teks($input, 'nama_pemesan'),
        'no_hp'             => ambil_teks($input, 'no_hp'),
        'id_paket'          => (int)ambil_teks($input, 'id_paket'),
        'tanggal_berangkat' => ambil_teks($input, 'tanggal_berangkat'),
        'lama_hari'         => ambil_teks($input, 'lama_hari'),
        'jumlah_peserta'    => ambil_teks($input, 'jumlah_peserta'),
        'catatan'           => ambil_teks($input, 'catatan'),
        'penginapan'        => in_array('penginapan', $dipilih, true) ? 1 : 0,
        'transportasi'      => in_array('transportasi', $dipilih, true) ? 1 : 0,
        'makanan'           => in_array('makanan', $dipilih, true) ? 1 : 0,
    ];

    // Harga dan tagihan SELALU dihitung ulang di server
    $data['harga_paket'] = hitung_harga_paket($data, $layanan);
    $hari    = ctype_digit($data['lama_hari']) ? (int)$data['lama_hari'] : 0;
    $peserta = ctype_digit($data['jumlah_peserta']) ? (int)$data['jumlah_peserta'] : 0;
    $data['total_tagihan'] = hitung_total($hari, $peserta, $data['harga_paket']);

    $error = [];

    // Aturan: form yang belum diisi
    if ($data['nama_pemesan'] === '')      $error['nama_pemesan'] = 'Nama pemesan wajib diisi.';
    if ($data['no_hp'] === '')             $error['no_hp'] = 'Nomor HP wajib diisi.';
    if ($data['id_paket'] === 0)           $error['id_paket'] = 'Pilih salah satu paket.';
    if ($data['tanggal_berangkat'] === '') $error['tanggal_berangkat'] = 'Tanggal berangkat wajib diisi.';
    if ($data['lama_hari'] === '')         $error['lama_hari'] = 'Lama perjalanan wajib diisi.';
    if ($data['jumlah_peserta'] === '')    $error['jumlah_peserta'] = 'Jumlah peserta wajib diisi.';
    if ($data['harga_paket'] === 0)        $error['layanan'] = 'Pilih minimal satu layanan.';

    if (!empty($error)) {
        $error['umum'] = 'Data form pemesanan belum terisi lengkap. Periksa kolom yang ditandai.';
        return [$error, $data];
    }

    // Aturan: format isian
    if (mb_strlen($data['nama_pemesan']) > 100) {
        $error['nama_pemesan'] = 'Nama pemesan maksimal 100 karakter.';
    }
    if (!preg_match('/^[0-9+]{9,15}$/', $data['no_hp'])) {
        $error['no_hp'] = 'Gunakan 9 sampai 15 digit angka.';
    }
    if (mb_strlen($data['catatan']) > 255) {
        $error['catatan'] = 'Catatan maksimal 255 karakter.';
    }

    // Paket harus ada di database
    $stmt = $koneksi->prepare("SELECT id FROM paket_wisata WHERE id = ?");
    $stmt->bind_param("i", $data['id_paket']);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        $error['id_paket'] = 'Paket yang dipilih tidak ditemukan.';
    }

    // Tanggal
    $tgl = DateTime::createFromFormat('!Y-m-d', $data['tanggal_berangkat']);
    if (!$tgl || $tgl->format('Y-m-d') !== $data['tanggal_berangkat']) {
        $error['tanggal_berangkat'] = 'Format tanggal tidak valid.';
    } elseif ($wajib_mendatang && $tgl < new DateTime('today')) {
        $error['tanggal_berangkat'] = 'Tanggal berangkat tidak boleh sebelum hari ini.';
    }

    if ($hari < 1 || $hari > 30) {
        $error['lama_hari'] = 'Isi antara 1 sampai 30 hari.';
    }
    if ($peserta < 1 || $peserta > 100) {
        $error['jumlah_peserta'] = 'Isi antara 1 sampai 100 orang.';
    }

    return [$error, $data];
}