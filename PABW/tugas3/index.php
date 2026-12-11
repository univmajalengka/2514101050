<?php
include("koneksi.php");

$status = $_GET['status'] ?? '';

$daftar_pesan = [
    'sukses' => ['Data pendaftaran berhasil disimpan.', 'border-green-300 bg-green-50 text-green-800'],
    'gagal'  => ['Data gagal disimpan. Silakan coba lagi.', 'border-red-300 bg-red-50 text-red-800'],
];

// fungsi kecil untuk mengamankan teks sebelum ditampilkan di HTML
function e($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

$data    = [];
$error_db = false;

try {
    $hasil = mysqli_query($db, "SELECT * FROM calon_siswa ORDER BY id DESC");
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $data[] = $baris;
    }
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $error_db = true;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Calon Siswa | SMK Coding</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 antialiased">
    <main class="mx-auto max-w-4xl px-4 py-10">

        <header class="mb-6 flex items-end justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold">Daftar Calon Siswa</h1>
                <p class="mt-1 text-sm text-gray-600">SMK Coding</p>
            </div>
            <a href="form-daftar.php"
               class="rounded bg-blue-700 px-4 py-2 text-sm font-medium text-white hover:bg-blue-800">
                Daftar Baru
            </a>
        </header>

        <?php if (isset($daftar_pesan[$status])): ?>
            <div class="mb-5 rounded border px-4 py-3 text-sm <?= $daftar_pesan[$status][1] ?>">
                <?= $daftar_pesan[$status][0] ?>
            </div>
        <?php endif; ?>

        <?php if ($error_db): ?>
            <div class="mb-5 rounded border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
                Data tidak dapat dimuat. Pastikan tabel calon_siswa sudah dibuat.
            </div>
        <?php endif; ?>

        <div class="overflow-x-auto rounded border border-gray-300 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-300 bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-medium">No</th>
                        <th class="px-4 py-3 font-medium">Nama</th>
                        <th class="px-4 py-3 font-medium">Alamat</th>
                        <th class="px-4 py-3 font-medium">Jenis Kelamin</th>
                        <th class="px-4 py-3 font-medium">Agama</th>
                        <th class="px-4 py-3 font-medium">Sekolah Asal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if (count($data) === 0): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                Belum ada data pendaftar.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($data as $i => $siswa): ?>
                        <tr>
                            <td class="px-4 py-3"><?= $i + 1 ?></td>
                            <td class="px-4 py-3"><?= e($siswa['nama']) ?></td>
                            <td class="px-4 py-3"><?= e($siswa['alamat']) ?></td>
                            <td class="px-4 py-3"><?= e(ucfirst($siswa['jenis_kelamin'])) ?></td>
                            <td class="px-4 py-3"><?= e($siswa['agama']) ?></td>
                            <td class="px-4 py-3"><?= e($siswa['sekolah_asal']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p class="mt-3 text-sm text-gray-600">Total pendaftar: <?= count($data) ?></p>

    </main>
</body>
</html>