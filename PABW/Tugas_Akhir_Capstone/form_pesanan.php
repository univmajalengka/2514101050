<?php
// form_pesanan.php — form pemesanan, dipakai pemesanan.php (publik) dan admin/edit.php
// Variabel: $data, $paket_list, $layanan, $error, $aksi, $teks_tombol, $link_batal, $min_tanggal, $mode_admin (opsional)
$mode_admin = $mode_admin ?? false;
$pesan_umum = $error['umum'] ?? (empty($error) ? '' : 'Ada isian yang perlu diperbaiki. Periksa kolom yang ditandai.');
$kelas_label = "block font-bold text-hijau-700";
$kelas_grup_error = "outline outline-2 outline-red-300 outline-offset-4";
?>
<form id="formPesanan" method="post" action="<?= e($aksi) ?>" novalidate>
  <?= csrf_input() ?>

  <div id="pesanError" class="<?= $pesan_umum ? '' : 'hidden' ?> mb-6 rounded-md border border-red-300 bg-red-50 p-4 text-sm text-red-800" role="alert"><?= e($pesan_umum) ?></div>

  <div class="grid gap-8 lg:grid-cols-[1fr_20rem]">

    <!-- ============ kolom kiri: isian ============ -->
    <div class="space-y-10">

      <!-- 1. paket -->
      <section>
        <h2 class="flex items-center gap-3 font-serif text-xl font-bold">
          <span class="flex h-7 w-7 items-center justify-center rounded-full bg-hijau-500 text-sm text-white">1</span>
          Pilih paket
        </h2>
        <div id="grupPaket" class="mt-4 grid gap-3 rounded-lg <?= isset($error['id_paket']) ? $kelas_grup_error : '' ?>">
          <?php foreach ($paket_list as $p): ?>
          <label class="block cursor-pointer">
            <input type="radio" name="id_paket" value="<?= (int)$p['id'] ?>" data-nama="<?= e($p['nama_paket']) ?>" class="peer sr-only" <?= ((int)$data['id_paket'] === (int)$p['id']) ? 'checked' : '' ?>>
            <span class="flex gap-3 rounded-lg border border-stone-300 bg-white p-3 transition hover:border-hijau-500 peer-checked:border-hijau-500 peer-checked:bg-green-50 peer-checked:ring-1 peer-checked:ring-hijau-500 peer-focus-visible:ring-2 peer-focus-visible:ring-hijau-500">
              <span class="h-16 w-16 shrink-0 rounded-md bg-stone-300 bg-cover bg-center" style="background-image:url('<?= e($p['gambar']) ?>')"></span>
              <span class="min-w-0">
                <span class="block text-xs font-bold text-hijau-700"><?= e($p['kategori']) ?></span>
                <span class="block font-serif text-lg font-bold leading-tight"><?= e($p['nama_paket']) ?></span>
                <span class="mt-1 block text-sm text-stone-600"><?= e($p['cocok_untuk']) ?></span>
              </span>
            </span>
          </label>
          <?php endforeach; ?>
        </div>
        <?= pesan_error($error, 'id_paket') ?>
      </section>

      <!-- 2. rencana perjalanan -->
      <section>
        <h2 class="flex items-center gap-3 font-serif text-xl font-bold">
          <span class="flex h-7 w-7 items-center justify-center rounded-full bg-hijau-500 text-sm text-white">2</span>
          Rencana perjalanan
        </h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-3">
          <div>
            <label for="tanggal_berangkat" class="<?= $kelas_label ?>">Tanggal berangkat</label>
            <input id="tanggal_berangkat" name="tanggal_berangkat" type="date" <?= $min_tanggal ? 'min="' . e($min_tanggal) . '"' : '' ?> value="<?= e($data['tanggal_berangkat']) ?>" class="<?= kelas_input($error, 'tanggal_berangkat') ?>">
            <?= pesan_error($error, 'tanggal_berangkat') ?>
          </div>
          <div>
            <label for="lama_hari" class="<?= $kelas_label ?>">Lama perjalanan (hari)</label>
            <input id="lama_hari" name="lama_hari" type="number" min="1" max="30" value="<?= e($data['lama_hari']) ?>" class="<?= kelas_input($error, 'lama_hari') ?>">
            <?= pesan_error($error, 'lama_hari') ?>
          </div>
          <div>
            <label for="jumlah_peserta" class="<?= $kelas_label ?>">Jumlah peserta</label>
            <input id="jumlah_peserta" name="jumlah_peserta" type="number" min="1" max="100" value="<?= e($data['jumlah_peserta']) ?>" class="<?= kelas_input($error, 'jumlah_peserta') ?>">
            <?= pesan_error($error, 'jumlah_peserta') ?>
          </div>
        </div>
      </section>

      <!-- 3. layanan (tarif dari database) -->
      <section>
        <h2 class="flex items-center gap-3 font-serif text-xl font-bold">
          <span class="flex h-7 w-7 items-center justify-center rounded-full bg-hijau-500 text-sm text-white">3</span>
          Pelayanan paket perjalanan
        </h2>
        <p class="mt-1 text-sm text-stone-600">Pilih layanan yang dibutuhkan. Boleh lebih dari satu.</p>
        <div id="grupLayanan" class="mt-4 grid gap-3 rounded-lg sm:grid-cols-3 <?= isset($error['layanan']) ? $kelas_grup_error : '' ?>">
          <?php foreach ($layanan as $kode => $l): ?>
          <label class="block cursor-pointer">
            <input type="checkbox" name="layanan[]" value="<?= e($kode) ?>" data-harga="<?= (int)$l['tarif'] ?>" data-nama="<?= e($l['nama']) ?>" class="peer sr-only" <?= !empty($data[$kode]) ? 'checked' : '' ?>>
            <span class="block h-full rounded-lg border border-stone-300 bg-white p-4 transition hover:border-hijau-500 peer-checked:border-hijau-500 peer-checked:bg-green-50 peer-checked:ring-1 peer-checked:ring-hijau-500 peer-focus-visible:ring-2 peer-focus-visible:ring-hijau-500">
              <span class="block font-bold"><?= e($l['nama']) ?></span>
              <span class="mt-1 block text-sm text-stone-600"><?= e($l['keterangan']) ?></span>
              <span class="mt-2 block text-sm font-bold text-hijau-700"><?= e(rupiah($l['tarif'])) ?> <span class="font-normal text-stone-500">/ orang / hari</span></span>
            </span>
          </label>
          <?php endforeach; ?>
        </div>
        <?= pesan_error($error, 'layanan') ?>
      </section>

      <!-- 4. data pemesan -->
      <section>
        <h2 class="flex items-center gap-3 font-serif text-xl font-bold">
          <span class="flex h-7 w-7 items-center justify-center rounded-full bg-hijau-500 text-sm text-white">4</span>
          Data pemesan
        </h2>
        <div class="mt-4 grid gap-5 sm:grid-cols-2">
          <div>
            <label for="nama_pemesan" class="<?= $kelas_label ?>">Nama pemesan</label>
            <input id="nama_pemesan" name="nama_pemesan" type="text" maxlength="100" autocomplete="name" value="<?= e($data['nama_pemesan']) ?>" class="<?= kelas_input($error, 'nama_pemesan') ?>">
            <?= pesan_error($error, 'nama_pemesan') ?>
          </div>
          <div>
            <label for="no_hp" class="<?= $kelas_label ?>">Nomor HP</label>
            <input id="no_hp" name="no_hp" type="tel" maxlength="15" autocomplete="tel" placeholder="08xxxxxxxxxx" value="<?= e($data['no_hp']) ?>" class="<?= kelas_input($error, 'no_hp') ?>">
            <?= pesan_error($error, 'no_hp') ?>
          </div>
        </div>
        <div class="mt-5">
          <label for="catatan" class="<?= $kelas_label ?>">Catatan <span class="font-normal text-stone-500">(opsional)</span></label>
          <textarea id="catatan" name="catatan" rows="3" maxlength="255" placeholder="Contoh: asal rombongan, permintaan khusus" class="<?= kelas_input($error, 'catatan') ?>"><?= e($data['catatan'] ?? '') ?></textarea>
          <?= pesan_error($error, 'catatan') ?>
        </div>
      </section>

      <?php if ($mode_admin): ?>
      <!-- 5. status (khusus admin) -->
      <section>
        <h2 class="flex items-center gap-3 font-serif text-xl font-bold">
          <span class="flex h-7 w-7 items-center justify-center rounded-full bg-arang-900 text-sm text-white">5</span>
          Status pesanan
        </h2>
        <div class="mt-4 max-w-xs">
          <label for="status" class="<?= $kelas_label ?>">Status</label>
          <select id="status" name="status" class="<?= kelas_input($error, 'status') ?>">
            <?php foreach (STATUS_PESANAN as $s): ?>
              <option value="<?= e($s) ?>" <?= (($data['status'] ?? '') === $s) ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
          <?= pesan_error($error, 'status') ?>
        </div>
      </section>
      <?php endif; ?>

    </div>

    <!-- ============ kolom kanan: ringkasan ============ -->
    <aside class="h-fit rounded-lg border border-stone-300 bg-white p-5 lg:sticky lg:top-24">
      <h2 class="font-serif text-xl font-bold">Ringkasan pesanan</h2>

      <dl class="mt-4 space-y-3 text-sm">
        <div class="flex justify-between gap-4"><dt class="text-stone-500">Paket</dt><dd id="ringkasPaket" class="text-right font-bold">Belum dipilih</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-stone-500">Waktu &amp; peserta</dt><dd id="ringkasWaktu" class="text-right font-bold">–</dd></div>
        <div class="flex justify-between gap-4"><dt class="text-stone-500">Layanan</dt><dd id="ringkasLayanan" class="text-right font-bold">Belum dipilih</dd></div>
      </dl>

      <div class="mt-5 space-y-4 border-t border-stone-200 pt-5">
        <div>
          <label for="hargaPaket" class="block text-sm font-bold text-hijau-700">Harga Paket Perjalanan</label>
          <input id="hargaPaket" type="text" readonly value="<?= e(rupiah($data['harga_paket'] ?? 0)) ?>" class="mt-1 w-full rounded-md border border-stone-300 bg-kertas2 px-3 py-2 font-bold">
          <p class="mt-1 text-xs text-stone-500">per orang per hari</p>
        </div>
        <div>
          <label for="totalTagihan" class="block text-sm font-bold text-hijau-700">Jumlah Tagihan</label>
          <input id="totalTagihan" type="text" readonly value="<?= e(rupiah($data['total_tagihan'] ?? 0)) ?>" class="mt-1 w-full rounded-md border border-stone-300 bg-kertas2 px-3 py-2 text-lg font-bold text-hijau-700">
          <p class="mt-1 text-xs text-stone-500">lama perjalanan × jumlah peserta × harga paket</p>
        </div>
      </div>

      <button type="submit" class="mt-6 w-full rounded-md bg-hijau-500 px-5 py-3 font-bold text-white transition-colors hover:bg-hijau-600"><?= e($teks_tombol) ?></button>
      <a href="<?= e($link_batal) ?>" class="mt-3 block text-center text-sm underline hover:text-hijau-600">Batal</a>
    </aside>

  </div>
</form>