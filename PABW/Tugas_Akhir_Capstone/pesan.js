// Dipakai halaman pemesanan dan admin/edit: ringkasan otomatis + cek isian kosong
const form = document.getElementById("formPesanan");
const ringkasPaket = document.getElementById("ringkasPaket");
const ringkasWaktu = document.getElementById("ringkasWaktu");
const ringkasLayanan = document.getElementById("ringkasLayanan");
const hargaPaket = document.getElementById("hargaPaket");
const totalTagihan = document.getElementById("totalTagihan");
const pesanError = document.getElementById("pesanError");

function rupiah(angka) {
  return "Rp" + angka.toLocaleString("id-ID");
}

// harga paket = jumlah tarif layanan yang dicentang
// tagihan     = hari x peserta x harga paket
function hitung() {
  const paket = form.querySelector('input[name="id_paket"]:checked');
  ringkasPaket.textContent = paket ? paket.dataset.nama : "Belum dipilih";

  let harga = 0;
  const namaLayanan = [];
  form.querySelectorAll('input[name="layanan[]"]:checked').forEach(cb => {
    harga += Number(cb.dataset.harga);
    namaLayanan.push(cb.dataset.nama);
  });
  ringkasLayanan.textContent = namaLayanan.length ? namaLayanan.join(", ") : "Belum dipilih";

  const hari = Number(form.lama_hari.value) || 0;
  const peserta = Number(form.jumlah_peserta.value) || 0;
  ringkasWaktu.textContent = hari && peserta ? hari + " hari × " + peserta + " orang" : "–";

  hargaPaket.value = rupiah(harga);
  totalTagihan.value = rupiah(hari * peserta * harga);
}

form.addEventListener("input", hitung);
form.addEventListener("change", hitung);
hitung();

// tanda merah pada kolom yang kosong
function tandaiInput(el, salah) {
  el.classList.toggle("border-red-400", salah);
  el.classList.toggle("border-stone-300", !salah);
}
function tandaiGrup(el, salah) {
  ["outline", "outline-2", "outline-red-300", "outline-offset-4"].forEach(k => el.classList.toggle(k, salah));
}

// kalau ada isian kosong: tampilkan pesan dan batalkan pengiriman
form.addEventListener("submit", e => {
  const wajib = ["nama_pemesan", "no_hp", "tanggal_berangkat", "lama_hari", "jumlah_peserta"];
  let adaKosong = false;

  wajib.forEach(nama => {
    const kosong = form[nama].value.trim() === "";
    tandaiInput(form[nama], kosong);
    if (kosong) adaKosong = true;
  });

  const tanpaPaket = !form.querySelector('input[name="id_paket"]:checked');
  const tanpaLayanan = !form.querySelector('input[name="layanan[]"]:checked');
  tandaiGrup(document.getElementById("grupPaket"), tanpaPaket);
  tandaiGrup(document.getElementById("grupLayanan"), tanpaLayanan);

  if (adaKosong || tanpaPaket || tanpaLayanan) {
    e.preventDefault();
    pesanError.textContent = "Data form pemesanan belum terisi lengkap. Periksa kolom yang ditandai.";
    pesanError.classList.remove("hidden");
    pesanError.scrollIntoView({ behavior: "smooth", block: "center" });
  }
});

// cegah kirim dobel saat halaman masih loading
form.addEventListener("submit", e => {
  if (e.defaultPrevented) return; // masih ada isian kosong

  const tombol = form.querySelector('button[type="submit"]');
  tombol.disabled = true;
  tombol.textContent = "Mengirim...";
});