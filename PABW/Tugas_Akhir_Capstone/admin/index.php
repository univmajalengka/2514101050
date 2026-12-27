<?php
require __DIR__ . '/auth.php';
wajib_login($koneksi);

$q      = ambil_teks($_GET, 'q');
$status = ambil_teks($_GET, 'status');
if ($status !== '' && !in_array($status, STATUS_PESANAN, true)) {
    $status = '';
}

// Daftar pesanan (dengan pencarian dan filter status)
$cari = '%' . $q . '%';
$sql = "SELECT p.*, w.nama_paket
        FROM pemesanan p
        JOIN paket_wisata w ON p.id_paket = w.id
        WHERE (p.nama_pemesan LIKE ? OR p.no_hp LIKE ?)
          AND (? = '' OR p.status = ?)
        ORDER BY p.id DESC";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param("ssss", $cari, $cari, $status, $status);
$stmt->execute();
$hasil = $stmt->get_result();

// Angka ringkasan
$ringkas = $koneksi->query("SELECT COUNT(*) AS total,
        COALESCE(SUM(status = 'Menunggu'), 0) AS menunggu,
        COALESCE(SUM(status = 'Dikonfirmasi'), 0) AS konfirmasi,
        COALESCE(SUM(CASE WHEN status <> 'Dibatalkan' THEN total_tagihan ELSE 0 END), 0) AS tagihan
        FROM pemesanan")->fetch_assoc();

$info = ambil_teks($_GET, 'info');
$pesan_info = [
    'diperbarui' => 'Pesanan berhasil diperbarui.',
    'dihapus'    => 'Pesanan berhasil dihapus.',
    'sesi'       => 'Aksi dibatalkan karena sesi formulir kedaluwarsa. Muat ulang halaman, lalu coba lagi.',
];

$judul_halaman = "Kelola Pesanan";
include __DIR__ . '/atas.php';
?>

<main class="mx-auto max-w-6xl px-5 py-5">
  <h1 class="font-serif text-2xl font-bold">Kelola pesanan</h1>
  <p class="text-stone-600">Lihat, ubah, atau hapus pesanan paket wisata.</p>

  <?php if (isset($pesan_info[$info])): ?>
    <div class="mt-4 rounded-md border border-hijau-500 bg-green-50 p-3 text-sm text-hijau-700" role="status"><?= e($pesan_info[$info]) ?></div>
  <?php endif; ?>

  <div id="ringkasan" class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-4">
    <div class="rounded-lg border border-stone-300 bg-white p-3">
      <p class="text-sm text-stone-500">Total pesanan</p>
      <p class="mt-1 font-serif text-2xl font-bold"><?= (int)$ringkas['total'] ?></p>
    </div>
    <div class="rounded-lg border border-stone-300 bg-white p-3">
      <p class="text-sm text-stone-500">Menunggu konfirmasi</p>
      <p class="mt-1 font-serif text-2xl font-bold"><?= (int)$ringkas['menunggu'] ?></p>
    </div>
    <div class="rounded-lg border border-stone-300 bg-white p-3">
      <p class="text-sm text-stone-500">Dikonfirmasi</p>
      <p class="mt-1 font-serif text-2xl font-bold"><?= (int)$ringkas['konfirmasi'] ?></p>
    </div>
    <div class="rounded-lg border border-stone-300 bg-white p-3">
      <p class="text-sm text-stone-500">Total tagihan (tanpa yang dibatalkan)</p>
      <p class="mt-1 font-serif text-2xl font-bold text-hijau-700"><?= e(rupiah($ringkas['tagihan'])) ?></p>
    </div>
  </div>

  <form id="formCari" method="get" class="mt-4 flex flex-wrap gap-3">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Cari nama atau nomor HP" class="min-w-[14rem] flex-1 rounded-md border border-stone-300 bg-white px-3 py-2 focus:border-hijau-500 focus:outline-none focus:ring-1 focus:ring-hijau-500">
    <select name="status" class="rounded-md border border-stone-300 bg-white px-3 py-2 focus:border-hijau-500 focus:outline-none focus:ring-1 focus:ring-hijau-500">
      <option value="">Semua status</option>
      <?php foreach (STATUS_PESANAN as $s): ?>
        <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
      <?php endforeach; ?>
    </select>
  </form>

  <div id="tabelPesanan">
    <?php if ($hasil->num_rows === 0): ?>
      <p class="mt-4 rounded-lg border border-stone-300 bg-white p-6 text-center text-stone-600">Tidak ada pesanan yang cocok.</p>
    <?php else: ?>
      <div class="mt-4 overflow-x-auto rounded-lg border border-stone-300 bg-white">
        <table class="w-full min-w-[900px] text-left text-sm">
          <thead class="bg-kertas2 text-hijau-700">
            <tr>
              <th class="px-3 py-2">Kode</th>
              <th class="px-3 py-2">Pemesan</th>
              <th class="px-3 py-2">Paket</th>
              <th class="px-3 py-2">Berangkat</th>
              <th class="px-3 py-2">Hari × peserta</th>
              <th class="px-3 py-2">Layanan</th>
              <th class="px-3 py-2">Tagihan</th>
              <th class="px-3 py-2">Status</th>
              <th class="px-3 py-2">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-200">
            <?php while ($r = $hasil->fetch_assoc()): ?>
              <tr class="align-top">
                <td class="whitespace-nowrap px-3 py-2 font-bold"><?= e(kode_pesanan($r['id'])) ?><br><span class="text-xs font-normal text-stone-500"><?= e(date('d-m-Y', strtotime($r['dibuat_pada']))) ?></span></td>
                <td class="px-3 py-2">
                  <span class="font-bold"><?= e($r['nama_pemesan']) ?></span><br>
                  <span class="text-stone-500"><?= e($r['no_hp']) ?></span>
                  <?php if (!empty($r['catatan'])): ?>
                    <br><span class="block max-w-[16rem] text-xs text-stone-500">“<?= e($r['catatan']) ?>”</span>
                  <?php endif; ?>
                </td>
                <td class="px-3 py-2"><?= e($r['nama_paket']) ?></td>
                <td class="whitespace-nowrap px-3 py-2"><?= e(date('d-m-Y', strtotime($r['tanggal_berangkat']))) ?></td>
                <td class="whitespace-nowrap px-3 py-2"><?= (int)$r['lama_hari'] ?> × <?= (int)$r['jumlah_peserta'] ?></td>
                <td class="px-3 py-2">
                  <?php foreach (daftar_layanan($r) as $nama): ?>
                    <span class="mb-1 mr-1 inline-block rounded bg-kertas2 px-2 py-0.5 text-xs"><?= e($nama) ?></span>
                  <?php endforeach; ?>
                </td>
                <td class="whitespace-nowrap px-3 py-2 font-bold text-hijau-700"><?= e(rupiah($r['total_tagihan'])) ?></td>
                <td class="px-3 py-2"><span class="inline-block rounded px-2 py-0.5 text-xs font-bold <?= kelas_status($r['status']) ?>"><?= e($r['status']) ?></span></td>
                <td class="whitespace-nowrap px-3 py-2">
                  <a href="edit.php?id=<?= (int)$r['id'] ?>" class="rounded-md border border-hijau-500 px-3 py-1 text-hijau-700 transition-colors hover:bg-hijau-500 hover:text-white">Edit</a>
                  <form method="post" action="hapus.php" class="inline" onsubmit="return confirm('Hapus pesanan <?= e(kode_pesanan($r['id'])) ?>? Tindakan ini tidak dapat dibatalkan.')">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <?= csrf_input() ?>
                    <button type="submit" class="rounded-md border border-red-400 px-3 py-1 text-red-700 transition-colors hover:bg-red-600 hover:text-white">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</main>

<script>
  const formCari = document.getElementById("formCari");
  let jeda;
  let urutan = 0;

  async function perbaruiData() {
    const nomor = ++urutan;

    try {
      const res = await fetch(location.href, { cache: "no-store" });
      if (!res.ok) return;
      const baru = new DOMParser().parseFromString(await res.text(), "text/html");
      if (nomor !== urutan) return; // sudah ada permintaan yang lebih baru

      ["ringkasan", "tabelPesanan"].forEach(id => {
        const lama = document.getElementById(id);
        const isi = baru.getElementById(id);
        if (lama && isi && lama.innerHTML !== isi.innerHTML) {
          lama.innerHTML = isi.innerHTML;
        }
      });
    } catch (e) {
      console.log("Gagal memperbarui data", e);
    }
  }

  function cari() {
    const params = new URLSearchParams(new FormData(formCari));
    history.replaceState(null, "", "index.php?" + params);
    perbaruiData();
  }

  // jalan tiap mengetik atau ganti status
  formCari.addEventListener("input", () => {
    clearTimeout(jeda);
    jeda = setTimeout(cari, 300);
  });

  // tombol Enter tidak perlu reload halaman
  formCari.addEventListener("submit", e => {
    e.preventDefault();
    clearTimeout(jeda);
    cari();
  });

  setInterval(() => {
    if (!document.hidden) perbaruiData();
  }, 5000);
</script>

<?php include __DIR__ . '/bawah.php'; ?>