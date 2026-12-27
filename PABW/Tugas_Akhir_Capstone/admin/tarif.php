<?php
require __DIR__ . '/auth.php';
wajib_login($koneksi);

$layanan = ambil_layanan($koneksi);
$error   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nilai = [];

    if (!csrf_valid()) {
        $error['umum'] = 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
    } else {
        $input_tarif = (isset($_POST['tarif']) && is_array($_POST['tarif'])) ? $_POST['tarif'] : [];
        foreach ($layanan as $kode => $l) {
            $teks = ambil_teks($input_tarif, $kode);
            if (!ctype_digit($teks) || (int)$teks < 1000 || (int)$teks > 100000000) {
                $error[$kode] = 'Isi angka antara 1.000 sampai 100.000.000.';
                $nilai[$kode] = $l['tarif'];
            } else {
                $nilai[$kode] = (int)$teks;
            }
        }
    }

    if (empty($error)) {
        $stmt = $koneksi->prepare("UPDATE layanan SET tarif = ? WHERE kode = ?");
        foreach ($nilai as $kode => $tarif) {
            $stmt->bind_param("is", $tarif, $kode);
            $stmt->execute();
        }
        header('Location: tarif.php?info=tersimpan');
        exit;
    }

    // saat ada error, kolom yang valid tetap memakai angka yang tadi diketik
    foreach ($nilai as $kode => $v) {
        $layanan[$kode]['tarif'] = $v;
    }
}

$info = ambil_teks($_GET, 'info');

$judul_halaman = "Tarif Layanan";
include __DIR__ . '/atas.php';
?>

<main class="mx-auto max-w-2xl px-5 py-6">
  <h1 class="font-serif text-2xl font-bold">Tarif layanan</h1>
  <p class="mt-1 text-stone-600">Atur harga tiap layanan, dihitung per orang per hari.</p>

  <?php if ($info === 'tersimpan'): ?>
    <div class="mt-4 rounded-md border border-hijau-500 bg-green-50 p-3 text-sm text-hijau-700" role="status">Tarif baru sudah disimpan.</div>
  <?php endif; ?>
  <?php if (!empty($error)): ?>
    <div class="mt-4 rounded-md border border-red-300 bg-red-50 p-3 text-sm text-red-800" role="alert"><?= e($error['umum'] ?? 'Tarif belum disimpan. Cek lagi angka yang ditandai.') ?></div>
  <?php endif; ?>

  <form method="post" class="mt-5 overflow-hidden rounded-xl border border-stone-300 bg-white shadow-sm" novalidate>
    <?= csrf_input() ?>

    <div class="divide-y divide-stone-200">
      <?php foreach ($layanan as $kode => $l): ?>
        <div class="grid gap-3 p-5 sm:grid-cols-[1fr_13rem] sm:items-center">
          <div>
            <label for="tarif_<?= e($kode) ?>" class="font-serif text-lg font-bold"><?= e($l['nama']) ?></label>
            <p class="text-sm text-stone-500"><?= e($l['keterangan']) ?></p>
          </div>
          <div>
            <div class="flex overflow-hidden rounded-md border <?= isset($error[$kode]) ? 'border-red-400' : 'border-stone-300' ?> focus-within:border-hijau-500 focus-within:ring-1 focus-within:ring-hijau-500">
              <span class="flex items-center bg-kertas2 px-3 font-bold text-stone-500">Rp</span>
              <input id="tarif_<?= e($kode) ?>" name="tarif[<?= e($kode) ?>]" type="number" min="1000" max="100000000" step="1000" inputmode="numeric" value="<?= (int)$l['tarif'] ?>" class="w-full min-w-0 px-3 py-2 text-right font-bold focus:outline-none">
            </div>
            <?= pesan_error($error, $kode) ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-stone-200 bg-kertas px-5 py-4">
      <p class="text-xs text-stone-500">Harga baru dipakai untuk pesanan berikutnya.</p>
      <button type="submit" class="rounded-md bg-hijau-500 px-5 py-2 font-bold text-white transition-colors hover:bg-hijau-600">Simpan perubahan</button>
    </div>
  </form>
</main>

<?php include __DIR__ . '/bawah.php'; ?>