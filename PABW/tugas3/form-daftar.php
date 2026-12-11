<?php
$status = $_GET['status'] ?? '';

$daftar_pesan = [
    'kosong'  => ['Semua kolom wajib diisi.', 'border-amber-300 bg-amber-50 text-amber-800'],
    'panjang' => ['Ada isian yang melebihi batas karakter.', 'border-amber-300 bg-amber-50 text-amber-800'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 antialiased">
    <main class="mx-auto max-w-xl px-4 py-10">

        <header class="mb-6 flex items-end justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold">Formulir Pendaftaran Siswa Baru</h1>
                <p class="mt-1 text-sm text-gray-600">SMK Coding</p>
            </div>
            <a href="index.php" class="text-sm text-blue-700 hover:underline">Lihat daftar pendaftar</a>
        </header>

        <?php if (isset($daftar_pesan[$status])): ?>
            <div class="mb-5 rounded border px-4 py-3 text-sm <?= $daftar_pesan[$status][1] ?>">
                <?= $daftar_pesan[$status][0] ?>
            </div>
        <?php endif; ?>

        <form action="proses-pendaftaran-2.php" method="POST"
              class="space-y-5 rounded border border-gray-300 bg-white p-6">

            <div>
                <label for="nama" class="block text-sm font-medium">Nama</label>
                <input type="text" id="nama" name="nama" maxlength="64" required
                       placeholder="Nama lengkap"
                       class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" maxlength="255" required
                          class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600"></textarea>
            </div>

            <fieldset>
                <legend class="text-sm font-medium">Jenis Kelamin</legend>
                <div class="mt-2 flex gap-6 text-sm">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="jenis_kelamin" value="laki-laki" required
                               class="text-blue-700 focus:ring-blue-600">
                        Laki-laki
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="jenis_kelamin" value="perempuan"
                               class="text-blue-700 focus:ring-blue-600">
                        Perempuan
                    </label>
                </div>
            </fieldset>

            <div>
                <label for="agama" class="block text-sm font-medium">Agama</label>
                <select id="agama" name="agama" required
                        class="mt-1 block w-full rounded border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
                    <option value="Islam">Islam</option>
                    <option value="Kristen">Kristen</option>
                    <option value="Hindu">Hindu</option>
                    <option value="Budha">Budha</option>
                    <option value="Atheis">Atheis</option>
                </select>
            </div>

            <div>
                <label for="sekolah_asal" class="block text-sm font-medium">Sekolah Asal</label>
                <input type="text" id="sekolah_asal" name="sekolah_asal" maxlength="64" required
                       placeholder="Nama sekolah"
                       class="mt-1 block w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-600 focus:outline-none focus:ring-1 focus:ring-blue-600">
            </div>

            <div class="pt-1">
                <input type="submit" name="daftar" value="Daftar"
                       class="cursor-pointer rounded bg-blue-700 px-5 py-2 text-sm font-medium text-white hover:bg-blue-800">
            </div>
        </form>

    </main>
</body>
</html>