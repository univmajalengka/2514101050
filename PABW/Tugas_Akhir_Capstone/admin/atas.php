<?php

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($judul_halaman) ?> · Admin Goa Jepang</title>
  <?php include __DIR__ . '/../head_umum.php'; ?>
</head>
<body class="min-h-screen bg-kertas2 font-sans text-[16px] leading-relaxed text-stone-800">

  <header class="bg-arang-900 text-white">
    <nav class="max-w-6xl mx-auto flex items-center justify-between px-5 h-16">
      <a href="index.php" class="text-lg">
        <span class="font-serif font-bold">Goa Jepang</span>
        <span class="text-hijau-400 ml-1">Coffee Space</span>
      </a>
      <button type="button" class="lg:hidden border border-white/50 px-3 py-1 text-sm rounded-md"
              onclick="document.getElementById('menuAdmin').classList.toggle('hidden')">Menu</button>
      <div id="menuAdmin" class="hidden absolute left-0 right-0 top-16 z-50 flex-col gap-3 bg-arang-900 px-5 pb-4 text-[15px] lg:static lg:flex lg:flex-row lg:items-center lg:gap-6 lg:p-0">
        <?php if (!empty($_SESSION['admin_id'])): ?>
          <a href="index.php" class="block hover:text-hijau-400">Pesanan</a>
          <a href="tarif.php" class="block hover:text-hijau-400">Tarif</a>
          <a href="akun.php" class="block hover:text-hijau-400">Akun</a>
        <?php endif; ?>
        <a href="../index.php" class="block hover:text-hijau-400">Lihat situs</a>
        <?php if (!empty($_SESSION['admin_id'])): ?>
          <a href="logout.php" class="block w-fit rounded-md bg-hijau-500 px-3 py-1.5 font-bold hover:bg-hijau-600">Keluar</a>
        <?php endif; ?>
      </div>
    </nav>
  </header>