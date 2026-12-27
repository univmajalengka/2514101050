<?php // admin/bawah.php — penutup halaman admin. Opsional: $skrip_halaman ?>
  <footer class="mt-10 bg-arang-900 text-white/70 text-sm">
    <div class="max-w-6xl mx-auto px-5 py-8">
      <div class="grid gap-6 sm:grid-cols-2">
        <div>
          <p class="font-serif font-bold text-lg"><span class="text-white">Goa Jepang</span> <span class="text-hijau-400">Coffee Space</span></p>
          <p class="mt-2">Halaman pengelolaan pesanan paket wisata.</p>
        </div>
        <div class="sm:text-right">
          <p class="text-white font-medium">Gian Pasha Novansyah - 2514101050</p>
          <p class="mt-1">Program Studi Informatika<br>Universitas Majalengka</p>
        </div>
      </div>
      <p class="mt-6 border-t border-white/15 pt-4">© 2026 Goa Jepang Coffee Space.</p>
    </div>
  </footer>  
  <?php if (!empty($skrip_halaman)): ?>
  <script src="<?= e($skrip_halaman) ?>"></script>
  <?php endif; ?>
</body>
</html>