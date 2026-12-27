<?php // head_umum.php — Tailwind, warna, dan font yang dipakai semua halaman PHP ?>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    arang: { 900: "#151915", 800: "#1e241e", 700: "#2c342c" },
                    hijau: { 400: "#86c493", 500: "#3f8f55", 600: "#2f7344", 700: "#245a35" },
                    kertas: "#f6f5ef",
                    kertas2: "#ebeee3"
                },
                fontFamily: {
                    serif: ["Fraunces", "Georgia", "serif"],
                    sans: ["Karla", "ui-sans-serif", "system-ui", "sans-serif"]
                }
            }
        }
    };
</script>
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;0,9..144,700;1,9..144,400&family=Karla:wght@400;500;700&display=swap" rel="stylesheet" />