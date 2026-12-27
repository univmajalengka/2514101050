<?php
require __DIR__ . '/auth.php';

if (!admin_terdaftar($koneksi)) {
    header('Location: pasang.php');
    exit;
}
if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$pesan = '';
$info_teks = [
    'siap'   => 'Akun admin berhasil dibuat. Silakan masuk.',
    'keluar' => 'Anda sudah keluar.',
];
$info = ambil_teks($_GET, 'info');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Batas percobaan: maksimal 5 kali gagal per 5 menit
    $gagal = $_SESSION['gagal'] ?? 0;
    $waktu = $_SESSION['gagal_waktu'] ?? 0;
    if (time() - $waktu >= 300) {
        $gagal = 0;
    }

    if (!csrf_valid()) {
        $pesan = 'Sesi formulir sudah kedaluwarsa. Muat ulang halaman, lalu coba lagi.';
    } elseif ($gagal >= 5) {
        $pesan = 'Terlalu banyak percobaan gagal. Coba lagi dalam beberapa menit.';
    } else {
        $username = ambil_teks($_POST, 'username');
        $password = (isset($_POST['password']) && is_string($_POST['password'])) ? $_POST['password'] : '';

        $stmt = $koneksi->prepare("SELECT id, nama, password_hash FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $akun = $stmt->get_result()->fetch_assoc();

        if ($akun && password_verify($password, $akun['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']   = (int)$akun['id'];
            $_SESSION['admin_nama'] = $akun['nama'];
            unset($_SESSION['gagal'], $_SESSION['gagal_waktu']);
            header('Location: index.php');
            exit;
        }

        $_SESSION['gagal']       = $gagal + 1;
        $_SESSION['gagal_waktu'] = time();
        $pesan = 'Username atau password salah.';
    }
}

$judul_halaman = "Masuk Admin";
include __DIR__ . '/atas.php';
?>

<main class="mx-auto max-w-sm px-5 py-10">
  <h1 class="text-center font-serif text-2xl font-bold">Masuk admin</h1>
  <p class="mt-1 text-center text-stone-600">Masuk untuk mengelola pesanan dan tarif.</p>

  <?php if (isset($info_teks[$info])): ?>
    <p class="mt-4 rounded-md border border-hijau-500 bg-green-50 p-3 text-sm text-hijau-700" role="status"><?= e($info_teks[$info]) ?></p>
  <?php endif; ?>

  <form method="post" class="mt-5 space-y-4 rounded-xl border border-stone-300 bg-white p-5 shadow-sm">
    <?= csrf_input() ?>
    <?php if ($pesan): ?>
      <p class="rounded-md border border-red-300 bg-red-50 p-3 text-sm text-red-800" role="alert"><?= e($pesan) ?></p>
    <?php endif; ?>
    <div>
      <label for="username" class="block text-sm font-bold">Username</label>
      <input id="username" name="username" type="text" autocomplete="username" required autofocus class="<?= kelas_input([], 'username') ?>">
    </div>
    <div>
      <label for="password" class="block text-sm font-bold">Password</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required class="<?= kelas_input([], 'password') ?>">
    </div>
    <button type="submit" class="w-full rounded-md bg-hijau-500 py-2.5 font-bold text-white transition-colors hover:bg-hijau-600">Masuk</button>
  </form>
</main>

<?php include __DIR__ . '/bawah.php'; ?>