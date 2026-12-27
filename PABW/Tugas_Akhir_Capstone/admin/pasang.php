<?php
require __DIR__ . '/auth.php';

// Halaman ini hanya bisa dipakai selama belum ada akun admin sama sekali
if (admin_terdaftar($koneksi)) {
    header('Location: login.php');
    exit;
}

$error = [];
$data  = ['username' => '', 'nama' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['username'] = ambil_teks($_POST, 'username');
    $data['nama']     = ambil_teks($_POST, 'nama');
    $pass1 = (isset($_POST['password'])  && is_string($_POST['password']))  ? $_POST['password']  : '';
    $pass2 = (isset($_POST['password2']) && is_string($_POST['password2'])) ? $_POST['password2'] : '';

    if (!csrf_valid()) {
        $error['umum'] = 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
    } else {
        if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $data['username'])) {
            $error['username'] = 'Username 4 sampai 30 karakter: huruf, angka, atau garis bawah.';
        }
        if ($data['nama'] === '' || mb_strlen($data['nama']) > 100) {
            $error['nama'] = 'Nama wajib diisi (maksimal 100 karakter).';
        }
        if (strlen($pass1) < 8) {
            $error['password'] = 'Password minimal 8 karakter.';
        } elseif ($pass1 !== $pass2) {
            $error['password2'] = 'Konfirmasi password tidak sama.';
        }
    }

    if (empty($error)) {
        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare("INSERT INTO admin (username, nama, password_hash) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $data['username'], $data['nama'], $hash);
        $stmt->execute();

        header('Location: login.php?info=siap');
        exit;
    }
}

$judul_halaman = "Buat Akun Admin";
include __DIR__ . '/atas.php';
?>

<main class="mx-auto max-w-sm px-5 py-8">
  <h1 class="text-center font-serif text-2xl font-bold">Buat akun admin</h1>
  <p class="mt-1 text-center text-stone-600">Cukup sekali, sebelum mulai mengelola pesanan.</p>

  <form method="post" class="mt-5 space-y-4 rounded-xl border border-stone-300 bg-white p-5 shadow-sm" novalidate>
    <?= csrf_input() ?>
    <?php if (isset($error['umum'])): ?>
      <p class="rounded-md border border-red-300 bg-red-50 p-3 text-sm text-red-800" role="alert"><?= e($error['umum']) ?></p>
    <?php endif; ?>
    <div>
      <label for="nama" class="block text-sm font-bold">Nama lengkap</label>
      <input id="nama" name="nama" type="text" maxlength="100" autocomplete="name" value="<?= e($data['nama']) ?>" class="<?= kelas_input($error, 'nama') ?>">
      <?= pesan_error($error, 'nama') ?>
    </div>
    <div>
      <label for="username" class="block text-sm font-bold">Username</label>
      <input id="username" name="username" type="text" maxlength="30" autocomplete="username" value="<?= e($data['username']) ?>" class="<?= kelas_input($error, 'username') ?>">
      <p class="mt-1 text-xs text-stone-500">4–30 karakter: huruf, angka, atau garis bawah.</p>
      <?= pesan_error($error, 'username') ?>
    </div>
    <div>
      <label for="password" class="block text-sm font-bold">Password</label>
      <input id="password" name="password" type="password" autocomplete="new-password" class="<?= kelas_input($error, 'password') ?>">
      <p class="mt-1 text-xs text-stone-500">Minimal 8 karakter.</p>
      <?= pesan_error($error, 'password') ?>
    </div>
    <div>
      <label for="password2" class="block text-sm font-bold">Ulangi password</label>
      <input id="password2" name="password2" type="password" autocomplete="new-password" class="<?= kelas_input($error, 'password2') ?>">
      <?= pesan_error($error, 'password2') ?>
    </div>
    <button type="submit" class="w-full rounded-md bg-hijau-500 py-2.5 font-bold text-white transition-colors hover:bg-hijau-600">Buat akun</button>
  </form>
</main>

<?php include __DIR__ . '/bawah.php'; ?>