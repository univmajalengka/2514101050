<?php
require 'koneksi.php';
require 'fungsi.php';
$daftar_paket = $koneksi->query("SELECT * FROM paket_wisata ORDER BY id");
$layanan = ambil_layanan($koneksi);
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Goa Jepang Coffee Space · Majalengka</title>
  <meta name="description" content="Goa Jepang Coffee Space, coffee space di kawasan situs bunker bersejarah di Kelurahan Tonjong, Majalengka." />

  <?php include 'head_umum.php'; ?>
</head>

<body class="bg-kertas text-stone-800 font-sans text-[17px] leading-relaxed">
<!-- navbar -->
  <header id="navbar" class="fixed top-0 inset-x-0 z-50 bg-arang-900 lg:bg-transparent transition-colors duration-300">
      <nav class="max-w-6xl mx-auto flex items-center justify-between px-5 h-16">
          <a href="#beranda" class="text-white text-lg">
              <span class="font-serif font-bold">Goa Jepang</span>
              <span class="text-hijau-400 ml-1">Coffee Space</span>
          </a>

          <ul class="hidden lg:flex items-center gap-6 text-[15px] text-white">
              <li><a href="#tentang" class="hover:text-hijau-400">Tentang</a></li>
              <li><a href="#galeri" class="hover:text-hijau-400">Galeri</a></li>
              <li><a href="#paket" class="hover:text-hijau-400">Paket</a></li>
              <li><a href="#menu" class="hover:text-hijau-400">Menu</a></li>
              <li><a href="#video" class="hover:text-hijau-400">Video</a></li>
              <li><a href="#lokasi" class="hover:text-hijau-400">Lokasi</a></li>
              <li><a href="pemesanan.php" class="rounded-md bg-hijau-500 px-3 py-1.5 font-bold transition-colors hover:bg-hijau-600">Pesan Paket</a></li>
          </ul>

          <button id="menuBtn" class="lg:hidden text-white border border-white/50 px-3 py-1 text-sm rounded-md" aria-label="Buka menu navigasi">Menu</button>
      </nav>
<!-- navbar hp -->
      <ul id="mobileMenu" class="hidden lg:hidden bg-arang-900 text-white text-[15px] px-5 pb-3">
          <li><a href="#tentang" class="block py-2 border-t border-white/10">Tentang</a></li>
          <li><a href="#aktivitas" class="block py-2 border-t border-white/10">Aktivitas</a></li>
          <li><a href="#galeri" class="block py-2 border-t border-white/10">Galeri</a></li>
          <li><a href="#paket" class="block py-2 border-t border-white/10">Paket</a></li>
          <li><a href="#menu" class="block py-2 border-t border-white/10">Menu</a></li>
          <li><a href="#video" class="block py-2 border-t border-white/10">Video</a></li>
          <li><a href="#lokasi" class="block py-2 border-t border-white/10">Lokasi</a></li>
          <li><a href="pemesanan.php" class="block py-2 border-t border-white/10 font-bold text-hijau-400">Pesan Paket</a></li>
      </ul>
  </header>

<!-- beranda -->
  <section id="beranda" class="relative min-h-screen flex items-end text-white bg-stone-600">
    <div role="img" aria-label="Area Goa Jepang Coffee Space" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/coffeespace.jpeg')"></div>
    <div class="absolute inset-0 bg-black/60"></div>
    <div class="relative max-w-6xl mx-auto w-full px-5 pb-24 md:pb-28">
        <p class="text-hijau-400 mb-3">Kelurahan Tonjong, Kabupaten Majalengka</p>
        <h1 class="font-serif text-4xl md:text-7xl font-bold leading-[1.2] md:leading-[1.2]">Goa Jepang <span class="mt-1 inline-block whitespace-nowrap md:inline bg-hijau-500 px-2 box-decoration-clone">Coffee Space</span></h1>
        <p class="mt-4 md:mt-5 max-w-xl text-white/85 md:text-xl">Menikmati kopi di tengah situs bersejarah Majalengka.</p>
        <a href="#tentang" class="inline-block mt-6 md:mt-8 bg-hijau-500 hover:bg-hijau-600 transition-colors px-7 py-3 rounded-md font-bold">Jelajahi</a>
    </div>
  </section>

<!-- sejarah -->
  <section id="tentang" class="py-20 px-5">
      <div class="max-w-6xl mx-auto">
        <div class="grid md:grid-cols-12 gap-8 md:gap-10 items-start">
            <div class="md:col-span-5 md:sticky md:top-24">
                <h2 class="font-serif text-3xl md:text-4xl font-bold">Tentang Goa Jepang</h2>
                <div class="relative mt-5 w-full h-56 md:h-[460px] rounded-lg overflow-hidden bg-stone-300 shadow-[8px_8px_0_#2f7344]">
                    <div role="img" aria-label="Bunker Goa Jepang" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/bunker.jpeg')"></div>
                </div>
            </div>

            <div class="md:col-span-7 divide-y divide-stone-300">
                <div class="pb-5">
                    <h3 class="font-serif text-xl font-bold text-hijau-700">Sejarah Singkat</h3>
                    <p class="mt-2 text-stone-700">
                      Goa Jepang adalah bunker bersejarah di Kelurahan Tonjong, berdampingan langsung dengan kompleks Kodim 0617/Majalengka.
                      Sejumlah sumber lokal mengaitkannya dengan masa kolonial Belanda dan aktivitas militer di Majalengka, sehingga menjadi salah satu jejak sejarah daerah.
                    </p>
                </div>

                <div class="py-5">
                    <h3 class="font-serif text-xl font-bold text-hijau-700">Asal Nama "Goa Jepang"</h3>
                    <p class="mt-2 text-stone-700">
                      Meski dikenal sebagai Goa Jepang, bangunan ini sebenarnya bunker pertahanan untuk kebutuhan militer.
                      Namanya melekat karena keterkaitannya dengan masa pendudukan Jepang, dan tetap dipakai hingga sekarang.
                    </p>
                </div>

                <div class="py-5">
                    <h3 class="font-serif text-xl font-bold text-hijau-700">Fungsi Situs</h3>
                    <p class="mt-2 text-stone-700">
                      Dinding kokoh dan pintu besinya menarik untuk diamati, sekaligus pengingat dinamika sejarah Majalengka pada masa kolonial dan pendudukan Jepang.
                      Kini kawasan sekitarnya menjadi ruang rekreasi yang memadukan wisata sejarah, kegiatan edukatif, dan tempat bersantai.
                    </p>
                </div>

                <div class="pt-5">
                    <h3 class="font-serif text-xl font-bold text-hijau-700">Revitalisasi Kawasan</h3>
                    <p class="mt-2 text-stone-700">
                      Pada 6 Februari 2026, Goa Jepang Coffee Space resmi dibuka di kawasan Goa Jepang, berdampingan langsung dengan Markas Kodim 0617/Majalengka.
                      Pengembangan ini menghidupkan kembali kawasan bersejarah agar nyaman dinikmati masyarakat, sekaligus memberi tempat bersantai dan menikmati hidangan sambil mengenal situs ini.
                    </p>
                </div>
            </div>
          </div>
      </div>
  </section>

<!-- wisata & aktivitas -->
  <section id="aktivitas" class="py-20 px-5 bg-kertas2">
      <div class="max-w-6xl mx-auto">
          <div class="text-center mb-12">
              <h2 class="font-serif text-3xl md:text-4xl font-bold">Wisata &amp; Aktivitas</h2>
              <p class="text-stone-600 mt-3">Menelusuri jejak sejarah, menikmati suasana, dan bersantai di Goa Jepang Coffee Space.</p>
          </div>

          <div class="flex flex-wrap justify-center gap-6">

              <article class="w-full md:w-[calc(50%_-_0.76rem)] lg:w-[calc(33.333%_-_1.01rem)] overflow-hidden rounded-lg border border-stone-300 bg-white">
                  <div class="relative h-44 bg-stone-300">
                      <div role="img" aria-label="Pintu bunker" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/pintubunker.jpeg')"></div>
                  </div>
                  <div class="p-5">
                      <p class="font-serif text-4xl font-bold text-hijau-500">01</p>
                      <h3 class="font-serif text-xl font-bold mt-1">Mengamati Bangunan Bunker</h3>
                      <p class="mt-2 text-[15px] text-stone-600 leading-relaxed">
                          Amati bentuk bangunan dan pintu besi bunker di area yang dibuka untuk umum, sesuai arahan petugas.
                      </p>
                  </div>
              </article>

              <article class="w-full md:w-[calc(50%_-_0.76rem)] lg:w-[calc(33.333%_-_1.01rem)] overflow-hidden rounded-lg border border-stone-300 bg-white">
                  <div class="relative h-44 bg-stone-300">
                      <div role="img" aria-label="Papan informasi sejarah" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/sejarah.jpeg')"></div>
                  </div>
                  <div class="p-5">
                      <p class="font-serif text-4xl font-bold text-hijau-500">02</p>
                      <h3 class="font-serif text-xl font-bold mt-1">Mengenal Jejak Sejarah</h3>
                      <p class="mt-2 text-[15px] text-stone-600 leading-relaxed">
                          Kenali sejarah bunker yang berkaitan dengan masa penjajahan dan pendudukan Jepang di Majalengka.
                      </p>
                  </div>
              </article>

              <article class="w-full md:w-[calc(50%_-_0.76rem)] lg:w-[calc(33.333%_-_1.01rem)] overflow-hidden rounded-lg border border-stone-300 bg-white">
                  <div class="relative h-44 bg-stone-300">
                      <div role="img" aria-label="Gazebo di area taman" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/gazebo.jpeg')"></div>
                  </div>
                  <div class="p-5">
                      <p class="font-serif text-4xl font-bold text-hijau-500">03</p>
                      <h3 class="font-serif text-xl font-bold mt-1">Bersantai di Taman dan Gazebo</h3>
                      <p class="mt-2 text-[15px] text-stone-600 leading-relaxed">
                          Beristirahat dan berbincang bersama teman atau keluarga di ruang terbuka sekitar bunker.
                      </p>
                  </div>
              </article>

              <article class="w-full md:w-[calc(50%_-_0.76rem)] lg:w-[calc(33.333%_-_1.01rem)] overflow-hidden rounded-lg border border-stone-300 bg-white">
                  <div class="relative h-44 bg-stone-300">
                      <div role="img" aria-label="Sajian makanan dan minuman" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/makanan.jpeg')"></div>
                  </div>
                  <div class="p-5">
                      <p class="font-serif text-4xl font-bold text-hijau-500">04</p>
                      <h3 class="font-serif text-xl font-bold mt-1">Menikmati Kuliner</h3>
                      <p class="mt-2 text-[15px] text-stone-600 leading-relaxed">
                          Nikmati kopi, teh, mi, dan aneka camilan di Goa Jepang Coffee Space. Daftarnya ada di bagian Menu.
                      </p>
                  </div>
              </article>

              <article class="w-full md:w-[calc(50%_-_0.76rem)] lg:w-[calc(33.333%_-_1.01rem)] overflow-hidden rounded-lg border border-stone-300 bg-white">
                  <div class="relative h-44 bg-stone-300">
                      <div role="img" aria-label="Area taman kawasan" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/taman.jpeg')"></div>
                  </div>
                  <div class="p-5">
                      <p class="font-serif text-4xl font-bold text-hijau-500">05</p>
                      <h3 class="font-serif text-xl font-bold mt-1">Fotografi dan Dokumentasi</h3>
                      <p class="mt-2 text-[15px] text-stone-600 leading-relaxed">
                          Abadikan kunjungan dengan latar bunker, taman, atau area coffee space. Untuk tripod dan video, ikuti ketentuan pengelola.
                      </p>
                  </div>
              </article>

          </div>
      </div>
  </section>

<!-- galeri -->
  <section id="galeri" class="py-20 px-5 bg-hijau-700">
    <div class="max-w-6xl mx-auto">
      <div class="text-center mb-12">
        <p class="text-hijau-400 font-semibold uppercase tracking-widest text-sm mb-2">Galeri</p>
        <h2 class="font-serif text-3xl md:text-4xl font-bold text-white">Dokumentasi Kunjungan</h2>
        <p class="text-white/70 mt-3">Pilih foto untuk melihat tampilan yang lebih besar.</p>
      </div>

      <div class="grid auto-rows-[clamp(6rem,28vw,9.5rem)] grid-cols-2 gap-3 md:auto-rows-[clamp(7rem,12vw,11rem)] md:grid-cols-4 md:gap-4">

        <!-- Papan nama -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300" data-src="images/papannama.jpeg" data-caption="Area luar · Papan nama Goa Jepang Coffee Space" aria-label="Perbesar foto: Papan nama Goa Jepang Coffee Space">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/papannama.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Area luar</span>Papan nama Goa Jepang Coffee Space</span>
          </div>
        </button>

        <!-- Parkiran -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300" data-src="images/parkiran.jpeg" data-caption="Area luar · Area parkir pengunjung" aria-label="Perbesar foto: Area parkir pengunjung">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/parkiran.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Area luar</span>Area parkir pengunjung</span>
          </div>
        </button>

        <!-- Bangunan cafe -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300 col-span-2 row-span-2" data-src="images/cafe.jpeg" data-caption="Coffee space · Bangunan Goa Jepang Coffee Space" aria-label="Perbesar foto: Bangunan Goa Jepang Coffee Space">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/cafe.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Coffee space</span>Bangunan Goa Jepang Coffee Space</span>
          </div>
        </button>

        <!-- Taman -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300" data-src="images/taman.jpeg" data-caption="Gazebo &amp; taman · Area taman kawasan" aria-label="Perbesar foto: Area taman kawasan">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/taman.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Gazebo &amp; taman</span>Area taman kawasan</span>
          </div>
        </button>

        <!-- Gazebo -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300" data-src="images/gazebo.jpeg" data-caption="Gazebo &amp; taman · Gazebo di area taman" aria-label="Perbesar foto: Gazebo di area taman">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/gazebo.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Gazebo &amp; taman</span>Gazebo di area taman</span>
          </div>
        </button>

        <!-- Tempat duduk -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300" data-src="images/tempatduduk.jpeg" data-caption="Coffee space · Area tempat duduk pengunjung" aria-label="Perbesar foto: Area tempat duduk pengunjung">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/tempatduduk.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Coffee space</span>Area tempat duduk pengunjung</span>
          </div>
        </button>

        <!-- Makanan -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300" data-src="images/makanan.jpeg" data-caption="Makanan · Sajian makanan dan minuman" aria-label="Perbesar foto: Sajian makanan dan minuman">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/makanan.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Makanan</span>Sajian makanan dan minuman</span>
          </div>
        </button>

        <!-- Pintu bunker -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300" data-src="images/pintubunker2.jpeg" data-caption="Bunker · Pintu masuk bunker" aria-label="Perbesar foto: Pintu masuk bunker">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/pintubunker2.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Bunker</span>Pintu masuk bunker</span>
          </div>
        </button>

        <!-- Lorong bunker -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300" data-src="images/lorong.jpeg" data-caption="Bunker · Lorong di dalam bunker" aria-label="Perbesar foto: Lorong di dalam bunker">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/lorong.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Bunker</span>Lorong di dalam bunker</span>
          </div>
        </button>

        <!-- Papan informasi sejarah -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300 col-span-2 row-span-2" data-src="images/sejarah.jpeg" data-caption="Sejarah · Papan informasi sejarah Goa Jepang" aria-label="Perbesar foto: Papan informasi sejarah Goa Jepang">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/sejarah.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Sejarah</span>Papan informasi sejarah Goa Jepang</span>
          </div>
        </button>

        <!-- Pengunjung di meja bersama makanan -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300 row-span-2 md:col-start-1 md:row-start-4" data-src="images/gwdanmakan.jpeg" data-caption="Pengunjung · Menikmati hidangan di coffee space" aria-label="Perbesar foto: Pengunjung menikmati hidangan di coffee space">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/gwdanmakan.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Pengunjung</span>Menikmati hidangan di coffee space</span>
          </div>
        </button>

        <!-- Pengunjung di depan bunker -->
        <button class="group relative h-full w-full overflow-hidden rounded-xl bg-stone-300 row-span-2 md:col-start-4 md:row-start-4" data-src="images/depanbunker.jpeg" data-caption="Pengunjung · Pengunjung di depan bunker" aria-label="Perbesar foto: Pengunjung di depan bunker">
          <div class="absolute inset-0 bg-cover bg-center transition duration-500 group-hover:scale-110" style="background-image:url('images/depanbunker.jpeg')"></div>
          <div class="absolute inset-0 flex items-end bg-gradient-to-t from-black/70 to-transparent p-3 opacity-0 transition group-hover:opacity-100">
            <span class="text-left text-xs text-white md:text-sm"><span class="block text-[11px] text-hijau-400">Pengunjung</span>Pengunjung di depan bunker</span>
          </div>
        </button>

      </div>
    </div>
  </section>

  <!-- lightbox/modalbox -->
  <div id="lightbox" class="hidden fixed inset-0 z-[60] cursor-pointer flex-col items-center justify-center gap-4 bg-black/90 p-4">
    <span class="absolute top-5 right-6 text-4xl leading-none text-white">&times;</span>
    <div id="lbImg" class="h-[70vh] w-full max-w-4xl rounded-lg bg-contain bg-center bg-no-repeat"></div>
    <p id="lbCaption" class="text-sm text-stone-300"></p>
  </div>

<!-- paket wisata -->
  <section id="paket" class="py-16 px-5 bg-kertas2">
      <div class="max-w-5xl mx-auto">
          <div class="text-center mb-8">
              <h2 class="font-serif text-3xl md:text-4xl font-bold">Paket Wisata</h2>
              <p class="text-stone-600 mt-2">Paket kunjungan ke kawasan Goa Jepang.</p>
          </div>

          <div class="flex flex-wrap justify-center gap-4">

              <?php while ($p = $daftar_paket->fetch_assoc()): ?>
              <article class="flex w-full max-w-sm flex-col overflow-hidden rounded-lg border border-stone-300 bg-white md:w-[calc(50%_-_0.51rem)] lg:w-[calc(33.333%_-_0.68rem)]">
                  <div class="relative h-48 bg-stone-300">
                      <div role="img" aria-label="<?= e($p['nama_paket']) ?>" class="absolute inset-0 bg-cover bg-center" style="background-image:url('<?= e($p['gambar']) ?>')"></div>
                      <span class="absolute top-2 left-2 rounded-md bg-arang-900/80 px-2 py-0.5 text-xs font-bold text-white"><?= e($p['kategori']) ?></span>
                  </div>
                  <div class="flex flex-1 flex-col p-4">
                      <h3 class="font-serif text-lg font-bold"><?= e($p['nama_paket']) ?></h3>
                      <p class="mt-1 mb-3 text-sm text-stone-600 leading-relaxed"><?= e($p['deskripsi']) ?></p>
                      <div class="mt-auto border-t border-stone-200 pt-3">
                          <a href="<?= e($p['link_youtube']) ?>" target="_blank" rel="noopener" class="text-sm underline text-hijau-700 hover:text-hijau-600">Tonton video promosi</a>
                          <a href="pemesanan.php?paket=<?= (int)$p['id'] ?>" class="mt-3 block rounded-md bg-hijau-500 py-2 text-center text-sm font-bold text-white transition-colors hover:bg-hijau-600">Pesan Paket</a>
                      </div>
                  </div>
              </article>
              <?php endwhile; ?>

          </div>
      </div>
  </section>

<!-- menu -->
    <section id="menu" class="py-20 px-5">
        <div class="max-w-6xl mx-auto">
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-center">Menu</h2>
            <!-- fav -->
            <h3 class="font-serif text-2xl text-hijau-600 mt-10 text-center">Menu Favorit</h3>
            <p class="text-stone-600 text-center">Tiga menu pilihan yang kami rekomendasikan.</p>

            <div class="mt-6 grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-6 max-w-5xl mx-auto">
              <article class="bg-white border border-stone-300 rounded-lg overflow-hidden">
                <div class="relative aspect-[3/4] bg-stone-300">
                  <div role="img" aria-label="Lemon Tea" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/lemontea.jpeg')"></div>
                </div>
                <div class="p-3 sm:p-4">
                  <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-1">
                    <h4 class="font-serif text-lg font-bold min-w-0">Lemon Tea</h4>
                    <span class="text-hijau-600 font-bold whitespace-nowrap">Rp16.000</span>
                  </div>
                  <p class="mt-2 text-[15px] text-stone-600">Perpaduan teh dan lemon dengan rasa segar dan sedikit asam, cocok untuk menemani waktu bersantai.</p>
                </div>
              </article>

              <article class="bg-white border border-stone-300 rounded-lg overflow-hidden">
                <div class="relative aspect-[3/4] bg-stone-300">
                  <div role="img" aria-label="Mie Bangladesh" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/miebangladesh.jpeg')"></div>
                </div>
                <div class="p-3 sm:p-4">
                  <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-1">
                    <h4 class="font-serif text-lg font-bold min-w-0">Mie Bangladesh</h4>
                    <span class="text-hijau-600 font-bold whitespace-nowrap">Rp17.000</span>
                  </div>
                  <p class="mt-2 text-[15px] text-stone-600">Mi berbumbu rempah dengan cita rasa gurih, disajikan hangat dan cukup mengenyangkan.</p>
                </div>
              </article>

              <article class="col-span-2 md:col-span-1 justify-self-center w-1/2 md:w-full bg-white border border-stone-300 rounded-lg overflow-hidden">
                <div class="relative aspect-[3/4] bg-stone-300">
                  <div role="img" aria-label="Rujak Cireng" class="absolute inset-0 bg-cover bg-center" style="background-image:url('images/rujakcireng.jpeg')"></div>
                </div>
                <div class="p-3 sm:p-4">
                  <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-1">
                    <h4 class="font-serif text-lg font-bold min-w-0">Rujak Cireng</h4>
                    <span class="text-hijau-600 font-bold whitespace-nowrap">Rp15.000</span>
                  </div>
                  <p class="mt-2 text-[15px] text-stone-600">Cireng goreng yang kenyal di dalam dan renyah di luar, disajikan dengan bumbu rujak bercita rasa manis, asam, dan pedas.</p>
                </div>
              </article>
            </div>
            <!-- lainnya -->
            <div class="mt-20 border-t border-stone-300 pt-12">
                <h3 class="font-serif text-2xl text-hijau-600 text-center">Menu Lainnya</h3>
                <p class="text-stone-600 text-center">Daftar menu lengkap.</p>
                <div class="mt-8 grid md:grid-cols-2 gap-x-16 gap-y-10">
                  <div>
                      <h4 class="font-serif italic text-xl text-hijau-700 border-b-2 border-hijau-500 pb-1 mb-3">Coffee</h4>
                      <ul class="space-y-2">
                        <li class="flex items-baseline gap-2"><span>Americano H/I</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>15.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Kopi Susu</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>18.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Latte H/I</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>18.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Kopi Lemon</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>19.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Sweet Bonbon</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>16.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Morning Osaka</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>19.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Butterscotch Latte</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>19.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Kopi Tubruk</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>14.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Filter Kopi</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>8.000</span></li>
                      </ul>
                  </div>
                  <div>
                      <h4 class="font-serif italic text-xl text-hijau-700 border-b-2 border-hijau-500 pb-1 mb-3">Non Coffee</h4>
                      <ul class="space-y-2">
                        <li class="flex items-baseline gap-2"><span>Matcha Latte H/I</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>20.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Coklat H/I</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>17.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Black Pink</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>20.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Susu H/I</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>12.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Strawberry Creamy</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>17.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Susu Mangga</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>17.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Mango Blend Soda</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>18.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Teh Manis H/I</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>10.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Teh Tarik H/I</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>16.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Lemon Tea H/I</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>16.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Strawberry Tea</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>16.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Mango Tea</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>16.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Mango Yakult</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>17.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Strawberry Yakult</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>17.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Air Mineral</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>5.000</span></li>
                      </ul>
                  </div>
                  <div>
                      <h4 class="font-serif italic text-xl text-hijau-700 border-b-2 border-hijau-500 pb-1 mb-3">Makanan Berat</h4>
                      <ul class="space-y-2">
                        <li class="flex items-baseline gap-2"><span>Rice Bowl Chicken Teriyaki</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>23.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Nasi Katsu Sambal Matah/BBQ/Ori</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>22.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Nasi Taichan Sambal Matah</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>20.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Nasi Goreng Kampung Spesial</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>21.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Mie Bangladesh</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>17.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Mie Spicy Chicken Katsu</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>20.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Spaghetti Carbonara</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>20.000</span></li>
                        <li class="flex items-baseline gap-2"><span>Kwetiaw Goreng</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>17.000</span></li>
                      </ul>
                  </div>
                  <div>
                      <h4 class="font-serif italic text-xl text-hijau-700 border-b-2 border-hijau-500 pb-1 mb-3">Camilan</h4>
                      <ul class="space-y-2">
                      <li class="flex items-baseline gap-2"><span>Rujak Cireng</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>15.000</span></li>
                      <li class="flex items-baseline gap-2"><span>French Fries</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>13.000</span></li>
                      <li class="flex items-baseline gap-2"><span>Mix Platter</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>13.000</span></li>
                      <li class="flex items-baseline gap-2"><span>Otak Otak</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>12.000</span></li>
                      <li class="flex items-baseline gap-2"><span>Roti Bakar Keju/Coklat</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>12.000</span></li>
                      <li class="flex items-baseline gap-2"><span>Pisang Bakar Keju/Coklat</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>12.000</span></li>
                      <li class="flex items-baseline gap-2"><span>Pisang Goreng</span><span class="flex-1 border-b border-dotted border-stone-400 -translate-y-1"></span><span>12.000</span></li>
                      </ul>
                  </div>
                </div>
                <p class="mt-10 text-sm text-stone-500 text-center">*Harga dapat berubah sewaktu-waktu.</p>
            </div>
        </div>
    </section>

<!-- video -->
  <section id="video" class="py-20 px-5 bg-arang-900 text-white">
    <div class="max-w-4xl mx-auto">
      <div class="text-center mb-8">
        <h2 class="font-serif text-3xl md:text-4xl font-bold">Video Perjalanan</h2>
        <p class="text-white/70 mt-2">Dokumentasi singkat dari pintu masuk, coffee space, informasi sejarah, hingga area bunker.</p>
      </div>
      <div class="relative w-full overflow-hidden rounded-lg border border-white/15 bg-arang-800" style="padding-top:56.25%">
        
        <!-- yt -->
        <iframe class="absolute inset-0 h-full w-full" src="https://www.youtube.com/embed/pO_NnF53yKk"
          title="Video perjalanan ke Goa Jepang Coffee Space" loading="lazy"
          referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
        </iframe>

        <!-- mp4 lokal -->
        <!-- <video class="absolute inset-0 h-full w-full" controls preload="metadata" playsinline>
          <source src="video/perjalanan.mp4" type="video/mp4" />
        </video> -->
      </div>

      <ol class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-4 text-[15px]">
        <li class="border-t-2 border-hijau-500 pt-2"><span class="text-hijau-400 font-bold">1</span> Pintu masuk</li>
        <li class="border-t-2 border-hijau-500 pt-2"><span class="text-hijau-400 font-bold">2</span> Coffee Space</li>
        <li class="border-t-2 border-hijau-500 pt-2"><span class="text-hijau-400 font-bold">3</span> Informasi Sejarah</li>
        <li class="border-t-2 border-hijau-500 pt-2"><span class="text-hijau-400 font-bold">4</span> Area bunker</li>
      </ol>
      <p class="mt-3 text-center text-sm text-white/60">
        Tautan video:
        <a href="https://www.youtube.com/watch?v=pO_NnF53yKk" target="_blank" rel="noopener" class="underline hover:text-hijau-400">youtube.com/watch?v=pO_NnF53yKk</a>
      </p>
    </div>
  </section>

<!-- lokasi -->
  <section id="lokasi" class="py-20 px-5 bg-kertas2">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12">
      <div>
        <h2 class="font-serif text-3xl md:text-4xl font-bold">Lokasi &amp; Akses</h2>
        <dl class="mt-8 space-y-6">
          <div>
            <dt class="font-bold text-hijau-700">Alamat</dt>
            <dd class="mt-1 leading-relaxed">
              Jl. Raya KH Abdul Halim, Kelurahan Tonjong, Kecamatan Majalengka, Kabupaten Majalengka, Jawa Barat.
              Berdampingan langsung dengan Markas Kodim 0617/Majalengka.
            </dd>
          </div>
          <div>
            <dt class="font-bold text-hijau-700">Informasi Akses</dt>
            <dd>
              <ul class="mt-2 space-y-2 list-disc pl-5 marker:text-hijau-500">
                <li><strong>Jam operasional:</strong> Selasa–Minggu, pukul 08.00–22.00 WIB.</li>
                <li><strong>Tiket masuk:</strong> gratis. Pengunjung cukup memesan menu di coffee space.</li>
                <li>Dapat dijangkau dengan sepeda motor maupun mobil melalui Jl. Raya KH Abdul Halim.</li>
                <li>Area parkir tersedia di sekitar lokasi.</li>
              </ul>
            </dd>
          </div>
        </dl>
      </div>

      <div class="flex flex-col gap-4">
        <!-- peta -->
        <div class="rounded-lg overflow-hidden border border-stone-300 h-96 md:h-full min-h-[360px]">
        <iframe class="w-full h-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                title="Peta lokasi Goa Jepang Majalengka"
                src="https://www.google.com/maps?q=Goa+Jepang+Majalengka&output=embed"></iframe>
      </div>
        <a href="https://www.google.com/maps/search/?api=1&amp;query=Goa+Jepang+Coffee+Space+Majalengka" target="_blank" rel="noopener noreferrer"
          class="w-full text-center bg-arang-900 hover:bg-hijau-600 text-white px-6 py-3 rounded-md font-bold transition-colors">
          Buka di Google Maps
        </a>
      </div>
    </div>
  </section>

<!-- footer -->
  <footer class="bg-arang-900 text-white/70 text-sm">
    <div class="max-w-6xl mx-auto px-5 py-10">
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
        <div>
          <a href="#beranda"
             class="inline-block font-serif font-bold text-lg">
            <span class="text-white">Goa Jepang</span>
            <span class="text-hijau-400">Coffee Space</span>
          </a>
          <p class="mt-3 leading-relaxed">Tempat menikmati kopi dan suasana santai di kawasan Tonjong, Majalengka.</p>
        </div>

        <div>
          <h3 class="font-bold text-white text-base">Navigasi</h3>
          <ul class="mt-3 grid grid-cols-2 grid-rows-5 grid-flow-col gap-x-6 gap-y-2">
            <li><a href="#beranda" class="hover:text-hijau-400 transition-colors">Beranda</a></li>
            <li><a href="#tentang" class="hover:text-hijau-400 transition-colors">Tentang</a></li>
            <li><a href="#aktivitas" class="hover:text-hijau-400 transition-colors">Aktivitas</a></li>
            <li><a href="#galeri" class="hover:text-hijau-400 transition-colors">Galeri</a></li>
            <li><a href="#paket" class="hover:text-hijau-400 transition-colors">Paket</a></li>
            <li><a href="pemesanan.php" class="hover:text-hijau-400 transition-colors">Pesan Paket</a></li>
            <li><a href="#menu" class="hover:text-hijau-400 transition-colors">Menu</a></li>
            <li><a href="#video" class="hover:text-hijau-400 transition-colors">Video</a></li>
            <li><a href="#lokasi" class="hover:text-hijau-400 transition-colors">Lokasi</a></li>
          </ul>
        </div>

        <div>
          <h3 class="font-bold text-white text-base">Tentang Pembuat</h3>
          <p class="mt-3 text-white font-medium">Gian Pasha Novansyah - 2514101050</p>
          <p class="mt-1 leading-relaxed">Program Studi Informatika<br>Universitas Majalengka</p>
          <p class="mt-3 text-xs text-white/50">Dibuat untuk memenuhi tugas mata kuliah <br> <b>Pengembangan Aplikasi Berbasis Web.</b></p>
        </div>
      </div>
      <div class="border-t border-white/15 mt-8 pt-5 flex flex-col sm:flex-row justify-between gap-2">
        <p>© 2026 Goa Jepang Coffee Space.</p>
        <p>Website profil wisata · Pengembangan Aplikasi Berbasis Web</p>
      </div>
    </div>
  </footer>
  <script src="script.js"></script>
</body>
</html>