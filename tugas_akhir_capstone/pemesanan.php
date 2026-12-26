<?php
// pemesanan.php
require 'koneksi.php';

// Logic untuk pre-select paket jika ada parameter 'paket' dari URL
$default_paket = $_GET['paket'] ?? '';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Pemesanan - Alun-Alun Majalengka</title>
  <script src="https://cdn.tailwindcss.com"></script>
  
  <style>
    :root {
      --accent: #ff7a18; /* Warna Oranye Utama */
    }
    .accent-bg { background-color: var(--accent); }
    .accent-text { color: var(--accent); }
    .accent-border:focus { border-color: var(--accent); box-shadow: 0 0 0 1px var(--accent); }
    
    /* Styling Checkbox/Radio kustom untuk aksen warna */
    input[type="checkbox"]:checked {
        background-color: var(--accent);
        border-color: var(--accent);
    }
    input[type="checkbox"]:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(255, 122, 24, 0.4);
    }
  </style>

</head>
<body class="antialiased bg-gray-100 text-gray-800">
  
  <header class="bg-white shadow-sm">
    <div class="max-w-6xl mx-auto p-4 flex justify-between items-center">
      <h1 class="text-xl font-bold accent-text">Form Pemesanan</h1>
      <a href="index.php" class="text-sm text-gray-600 hover:accent-text">← Kembali</a>
    </div>
  </header>
  
  <div class="max-w-3xl mx-auto py-12 px-4">
    
    <div class="bg-white p-8 rounded-xl shadow-2xl border-t-4 border-[#ff7a18]">
      <h2 class="text-2xl font-extrabold mb-6 text-gray-900">Isi Data Pesanan Anda</h2>
      
      <form action="proses_simpan.php" method="post" id="formPesan" class="space-y-6">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
            <input required name="nama" class="mt-1 w-full border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" placeholder="Masukkan nama Anda" />
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">No. HP</label>
            <input required name="hp" class="mt-1 w-full border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" placeholder="Contoh: 081234..." />
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" class="mt-1 w-full border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" placeholder="email@contoh.com" />
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Alamat</label>
            <textarea name="alamat" rows="1" class="mt-1 w-full border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" placeholder="Alamat lengkap"></textarea>
          </div>
        </div>
        
        <div class="pt-4 border-t border-gray-100">
          <label class="block text-base font-bold mb-2 accent-text">Pilih Paket</label>
          <select name="paket" id="paket" class="mt-1 w-full border border-gray-300 rounded-lg p-3 bg-white focus:outline-none accent-border transition duration-200" required>
            <option value="Alun-Alun Majalengka By City Tour" data-price="275000">Alun-Alun Majalengka By City Tour - Rp 275.000</option>
            <option value="Alun-Alun Majalengka By Online Tour" data-price="350000">Alun-Alun Majalengka By Online Tour - Rp 350.000</option>
            <option value="Alun-Alun Majalengka By Group Tour" data-price="300000">Alun-Alun Majalengka By Group Tour - Rp 300.000</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">Jumlah Orang</label>
          <input type="number" name="jumlah_orang" id="jumlah" value="1" min="1" class="mt-1 w-24 border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" required>
        </div>

        <div>
        <label class="block text-sm font-medium">Total</label>
        <div class="mt-1 text-xl font-bold text-[#ff7a18]" id="totalText">Rp 0</div>
        <input type="hidden" name="total" id="totalInput" value="0">
      </div>

      <div class="flex justify-end gap-3">
        <a href="index.php" class="px-4 py-2 rounded border">Batal</a>
        <button type="submit" class="px-4 py-2 rounded bg-[#ff7a18] text-white">Simpan Pesanan</button>
      </div>
    </form>
  </div>

<script>
// hitung total
function rupiah(n){ return 'Rp ' + n.toString().replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.'); }
function calc(){
  const paketSel = document.getElementById('paket');
  const paketPrice = parseInt(paketSel.selectedOptions[0].dataset.price || 0);
  const jumlah = Math.max(1, parseInt(document.getElementById('jumlah').value || 1));
  let layananPrice = 0;
  document.querySelectorAll('input[name=\"layanan[]\"]:checked').forEach(c=>{
    layananPrice += parseInt(c.dataset.price || 0);
  });
  const total = (paketPrice * jumlah) + layananPrice;
  document.getElementById('totalText').innerText = rupiah(total);
  document.getElementById('totalInput').value = total;
}
document.getElementById('paket').addEventListener('change', calc);
document.getElementById('jumlah').addEventListener('input', calc);
document.querySelectorAll('input[name=\"layanan[]\"]').forEach(i=>i.addEventListener('change', calc));
window.addEventListener('load', calc);
</script>

</body>
</html>