<?php
require __DIR__ . '/auth.php';
wajib_login($koneksi);

$id = (int)$_SESSION['admin_id'];
$stmt = $koneksi->prepare("SELECT username, nama, password_hash FROM admin WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$akun = $stmt->get_result()->fetch_assoc();

if (!$akun) {                         // akun sudah tidak ada di database
    header('Location: logout.php');
    exit;
}

$error = [];
$berhasil = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lama  = (isset($_POST['lama'])  && is_string($_POST['lama']))  ? $_POST['lama']  : '';
    $baru  = (isset($_POST['baru'])  && is_string($_POST['baru']))  ? $_POST['baru']  : '';
    $baru2 = (isset($_POST['baru2']) && is_string($_POST['baru2'])) ? $_POST['baru2'] : '';

    if (!csrf_valid()) {
        $error['umum'] = 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
    } else {
        if (!password_verify($lama, $akun['password_hash'])) {
            $error['lama'] = 'Password saat ini salah.';
        }
        if (strlen($baru) < 8) {
            $error['baru'] = 'Password baru minimal 8 karakter.';
        } elseif ($baru !== $baru2) {
            $error['baru2'] = 'Konfirmasi password tidak sama.';
        }
    }

    if (empty($error)) {
        $hash = password_hash($baru, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("UPDATE admin SET password_hash = ? WHERE id = ?");
        $stmt->bind_param("si", $hash, $id);
        $stmt->execute();
        session_regenerate_id(true);
        $berhasil = true;
    }
}

$judul_halaman = "Akun Admin";
include __DIR__ . '/atas.php';
?>

<main class="mx-auto max-w-sm px-5 py-6">
  <h1 class="font-serif text-2xl font-bold">Ganti password</h1>
  <p class="mt-1 text-stone-600">Akun: <strong><?= e($akun['nama']) ?></strong> (<?= e($akun['username']) ?>)</p>

  <?php if ($berhasil): ?>
    <p class="mt-4 rounded-md border border-hijau-500 bg-green-50 p-3 text-sm text-hijau-700" role="status">Password sudah diganti.</p>
  <?php endif; ?>
  <?php if (isset($error['umum'])): ?>
    <p class="mt-4 rounded-md border border-red-300 bg-red-50 p-3 text-sm text-red-800" role="alert"><?= e($error['umum']) ?></p>
  <?php endif; ?>

  <form method="post" class="mt-5 space-y-4 rounded-xl border border-stone-300 bg-white p-5 shadow-sm" novalidate>
    <?= csrf_input() ?>
    <div>
      <label for="lama" class="block text-sm font-bold">Password sekarang</label>
      <input id="lama" name="lama" type="password" autocomplete="current-password" class="<?= kelas_input($error, 'lama') ?>">
      <?= pesan_error($error, 'lama') ?>
    </div>
    <div>
      <label for="baru" class="block text-sm font-bold">Password baru</label>
      <input id="baru" name="baru" type="password" autocomplete="new-password" class="<?= kelas_input($error, 'baru') ?>">
      <p class="mt-1 text-xs text-stone-500">Minimal 8 karakter.</p>
      <?= pesan_error($error, 'baru') ?>
    </div>
    <div>
      <label for="baru2" class="block text-sm font-bold">Ulangi password baru</label>
      <input id="baru2" name="baru2" type="password" autocomplete="new-password" class="<?= kelas_input($error, 'baru2') ?>">
      <?= pesan_error($error, 'baru2') ?>
    </div>
    <button type="submit" class="w-full rounded-md bg-hijau-500 py-2.5 font-bold text-white transition-colors hover:bg-hijau-600">Simpan password</button>
  </form>
</main>

<?php include __DIR__ . '/bawah.php'; ?>