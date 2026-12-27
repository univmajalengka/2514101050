<?php
// header.php — kepala halaman + navbar untuk halaman publik selain beranda
// Variabel yang dibutuhkan: $judul_halaman
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($judul_halaman) ?> · Goa Jepang Coffee Space</title>
  <?php include __DIR__ . '/head_umum.php'; ?>
</head>

<body class="bg-kertas text-stone-800 font-sans text-[17px] leading-relaxed">

  <header class="sticky top-0 z-50 bg-arang-900">
      <nav class="max-w-6xl mx-auto flex items-center justify-between px-5 h-16">
          <a href="index.php" class="text-white text-lg">
              <span class="font-serif font-bold">Goa Jepang</span>
              <span class="text-hijau-400 ml-1">Coffee Space</span>
          </a>

          <ul class="hidden md:flex items-center gap-7 text-[15px] text-white">
              <li><a href="index.php" class="hover:text-hijau-400">Beranda</a></li>
              <li><a href="index.php#paket" class="hover:text-hijau-400">Paket</a></li>
              <li><a href="pemesanan.php" class="hover:text-hijau-400">Pesan Paket</a></li>
              <li><a href="admin/index.php" class="hover:text-hijau-400">Kelola Pesanan</a></li>
          </ul>

          <button id="menuBtn" class="md:hidden text-white border border-white/50 px-3 py-1 text-sm rounded-md" aria-label="Buka menu navigasi">Menu</button>
      </nav>

      <ul id="mobileMenu" class="hidden md:hidden bg-arang-900 text-white text-[15px] px-5 pb-3">
          <li><a href="index.php" class="block py-2 border-t border-white/10">Beranda</a></li>
          <li><a href="index.php#paket" class="block py-2 border-t border-white/10">Paket</a></li>
          <li><a href="pemesanan.php" class="block py-2 border-t border-white/10">Pesan Paket</a></li>
          <li><a href="admin/index.php" class="block py-2 border-t border-white/10">Kelola Pesanan</a></li>
      </ul>
  </header>