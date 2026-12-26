<?php
// edit_pesanan.php
require 'koneksi.php';
$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header('Location: data_pesanan.php'); exit; }

$stmt = $mysqli->prepare('SELECT * FROM pesanan WHERE id=?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
if (!$row) { die('Data tidak ditemukan'); }

// Data yang sudah dipilih dari database
$current_paket = $row['paket']; // Untuk pre-select di dropdown
$current_jumlah = $row['jumlah_orang']; // Untuk pre-fill jumlah
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Edit Pesanan #<?php echo $row['id']; ?></title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
  :root {
    --accent: #ff7a18; /* Warna Oranye Utama */
  }
  .accent-bg { background-color: var(--accent); }
  .accent-text { color: var(--accent); }
  .accent-border:focus { border-color: var(--accent); box-shadow: 0 0 0 1px var(--accent); }
  
  /* Styling Checkbox/Radio kustom untuk aksen warna */
  input[type="checkbox"] {
    appearance: none;
    width: 20px;
    height: 20px;
    border: 2px solid #ccc;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.1s, border-color 0.1s;
  }
  input[type="checkbox"]:checked {
    background-color: var(--accent);
    border-color: var(--accent);
    /* Tanda centang putih */
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M4 12.6111L8.92308 17.5L20 6.5' stroke='%23ffffff' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-size: 80%;
    background-repeat: no-repeat;
    background-position: center;
  }
  input[type="checkbox"]:focus {
    box-shadow: 0 0 0 3px rgba(255, 122, 24, 0.4);
    outline: none;
  }
</style>
</head>
<body class="antialiased bg-gray-100 text-gray-800">

  <header class="bg-white shadow-sm">
    <div class="max-w-6xl mx-auto p-4 flex justify-between items-center">
      <h1 class="text-xl font-bold accent-text">Edit Pesanan #<?php echo $row['id']; ?></h1>
      <a href="data_pesanan.php" class="text-sm text-gray-600 hover:accent-text">← Ke Daftar Pesanan</a>
    </div>
  </header>

  <div class="max-w-3xl mx-auto py-12 px-4">
    
    <div class="bg-white p-8 rounded-xl shadow-2xl border-t-4 border-[#ff7a18]">
      <h2 class="text-2xl font-extrabold mb-6 text-gray-900">Perbarui Data Pesanan</h2>
      
      <form action="proses_simpan.php" method="post" class="space-y-6">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Nama Lengkap</label>
            <input required name="nama" value="<?php echo htmlspecialchars($row['nama']); ?>" class="mt-1 w-full border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" placeholder="Masukkan nama Anda" />
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">No. HP</label>
            <input required name="hp" value="<?php echo htmlspecialchars($row['no_hp']); ?>" class="mt-1 w-full border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" placeholder="Contoh: 081234..." />
          </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" class="mt-1 w-full border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" placeholder="email@contoh.com" />
          </div>
          <div>
            <label class="block text-sm font-semibold mb-1">Alamat</label>
            <textarea name="alamat" rows="1" class="mt-1 w-full border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" placeholder="Alamat lengkap"><?php echo htmlspecialchars($row['alamat']); ?></textarea>
          </div>
        </div>
        
        <div class="pt-4 border-t border-gray-100">
          <label class="block text-base font-bold mb-2 accent-text">Pilih Paket</label>
          <select name="paket" id="paket"
              class="mt-1 w-full border border-gray-300 rounded-lg p-3 bg-white"
              required>
          
              <option value="Alun-Alun Majalengka By City Tour"
                  data-price="275000"
                  <?= $current_paket == 'Alun-Alun Majalengka By City Tour' ? 'selected' : '' ?>>
                  Alun-Alun Majalengka By City Tour - Rp 275.000
              </option>
          
              <option value="Alun-Alun Majalengka By Online Tour"
                  data-price="350000"
                  <?= $current_paket == 'Alun-Alun Majalengka By Online Tour' ? 'selected' : '' ?>>
                  Alun-Alun Majalengka By Online Tour - Rp 350.000
              </option>
          
              <option value="Alun-Alun Majalengka By Group Tour"
                  data-price="300000"
                  <?= $current_paket == 'Alun-Alun Majalengka By Group Tour' ? 'selected' : '' ?>>
                  Alun-Alun Majalengka By Group Tour - Rp 300.000
              </option>
          
          </select>
        </div>

        <div>
          <label class="block text-sm font-semibold mb-1">Jumlah Orang</label>
          <input 
            type="number" 
            name="jumlah_orang" 
            id="jumlah" 
            value="<?php echo $current_jumlah; ?>" 
            min="1" 
            class="mt-1 w-24 border border-gray-300 rounded-lg p-3 focus:outline-none accent-border transition duration-200" 
            required
          >
        </div>

        <div class="pt-4 border-t-2 border-dashed border-gray-200">
          <label class="block text-lg font-semibold mb-1">Total biaya</label>
          <div class="mt-1 text-2xl font-extrabold accent-text" id="totalText">Rp 0</div>
          <input type="hidden" name="total" id="totalInput" value="<?php echo $row['total']; ?>">
        </div>

        <div class="flex justify-end gap-3 pt-4">
          <a href="data_pesanan.php" class="px-6 py-3 rounded-lg border border-gray-300 hover:bg-gray-50 font-semibold">Batal</a>
          <button type="submit" class="px-6 py-3 rounded-lg accent-bg text-white font-semibold shadow-lg shadow-orange-300/50 hover:bg-orange-600 transition duration-300">
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
  
  <script>
  // hitung total
  function rupiah(n){ return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }

  function calc(){
    const paketSel = document.getElementById('paket');
    const paketPrice = parseInt(paketSel.selectedOptions[0].dataset.price || 0);
    
    let jumlahInput = document.getElementById('jumlah');
    let jumlah = Math.max(1, parseInt(jumlahInput.value || 1));
    jumlahInput.value = jumlah;
    
    let layananPrice = 0;
    document.querySelectorAll('input[name="layanan[]"]:checked').forEach(c=>{
      layananPrice += parseInt(c.dataset.price || 0);
    });
    
    const total = (paketPrice * jumlah) + layananPrice;
    
    document.getElementById('totalText').innerText = rupiah(total);
    document.getElementById('totalInput').value = total;
  }
  
  document.getElementById('paket').addEventListener('change', calc);
  document.getElementById('jumlah').addEventListener('input', calc);
  document.querySelectorAll('input[name="layanan[]"]').forEach(i=>i.addEventListener('change', calc));

  // Panggil calc saat halaman dimuat
  window.addEventListener('load', calc);
  </script>
</body>
</html>