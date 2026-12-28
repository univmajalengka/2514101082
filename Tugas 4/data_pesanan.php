<?php
require 'koneksi.php';
// Pastikan nama kolom 'id' sudah benar, sesuai dengan yang ada di tabel 'pesanan'
$res = $mysqli->query("SELECT * FROM pesanan ORDER BY id ASC");
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Daftar Pesanan - Alun-Alun Majalengka</title>
<script src="https://cdn.tailwindcss.com"></script>

<style>
/* Styling Modal Utama (sembunyikan secara default) */
.modal {
  display: none; /* Sembunyikan modal */
  position: fixed;
  z-index: 1000; /* Pastikan di atas elemen lain */
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0,0,0,0.4); /* Background gelap transparan */
}
/* Kotak Konten Modal */
.modal-content {
  background-color: #fefefe;
  /* Atur agar kotak muncul di tengah layar */
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  
  padding: 30px;
  border-radius: 8px;
  width: 300px; 
  max-width: 90%;
  text-align: center;
  box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}
</style>
</head>
<body class="bg-gray-50">
  <div class="max-w-6xl mx-auto p-6">
    <div class="flex justify-between items-center mb-4">
      <h1 class="text-2xl font-bold">Daftar Pesanan</h1>
      <a href="index.php" class="px-4 py-2 bg-[#ff7a18] text-white rounded">Kembali ke beranda</a>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg']=='success'): ?>
      <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">Pesanan berhasil disimpan.</div>
    <?php elseif(isset($_GET['msg']) && $_GET['msg']=='updated'): ?>
      <div class="mb-4 p-3 bg-blue-100 text-blue-800 rounded">Pesanan berhasil diperbarui.</div>
    <?php elseif(isset($_GET['msg']) && $_GET['msg']=='deleted'): ?>
      <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">Pesanan berhasil dihapus.</div>
    <?php endif; ?>

    <div class="bg-white rounded shadow overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-100">
          <tr>
            <th class="p-3 text-left">ID</th>
            <th class="p-3 text-left">Nama</th>
            <th class="p-3 text-left">No. HP</th>
            <th class="p-3 text-left">Paket</th>
            <th class="p-3 text-right">Jumlah</th>
            <th class="p-3 text-right">Total</th>
            <th class="p-3 text-left">Tanggal</th>
            <th class="p-3 text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php while($row = $res->fetch_assoc()): ?>
          <tr class="border-t">
            <td class="p-3"><?php echo $row['id']; ?></td>
            <td class="p-3"><?php echo htmlspecialchars($row['nama']); ?></td>
            <td class="p-3"><?php echo htmlspecialchars($row['no_hp']); ?></td>
            <td class="p-3"><?php echo htmlspecialchars($row['paket']); ?></td>
            <td class="p-3 text-right"><?php echo (int)$row['jumlah_orang']; ?></td>
            <td class="p-3 text-right"><?php echo number_format($row['total'],0,',','.'); ?></td>
            <td class="p-3">
              <?php
              $dt = new DateTime($row['created_at'], new DateTimeZone('America/Los_Angeles')); // UTC-8
              $dt->setTimezone(new DateTimeZone('Asia/Jakarta')); // WIB (UTC+7)
              echo $dt->format('Y-m-d H:i:s');
              ?>
           </td>
            <td class="p-3 text-center">
              <a href="edit_pesanan.php?id=<?php echo $row['id']; ?>" class="px-3 py-1 rounded border">Edit</a>
              
              <button 
                onclick="openDeleteModal(<?php echo $row['id']; ?>)" 
                class="px-3 py-1 rounded border text-red-600 hover:bg-red-50"
              >
                Hapus
              </button>
              
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h3 class="text-xl font-bold mb-4">Konfirmasi Hapus</h3>
    <p class="mb-6">Apakah anda yakin ingin menghapus pesanan ini?</p>
    <div class="flex gap-3 justify-center">
      <button onclick="closeDeleteModal()" class="px-4 py-2 rounded border">Batal</button>
      <button id="confirmDeleteBtn" class="px-4 py-2 rounded bg-red-600 text-white">Hapus</button>
    </div>
  </div>
</div>
<script>
let currentDeleteId = null;
const modal = document.getElementById("deleteModal");
const confirmBtn = document.getElementById("confirmDeleteBtn");

// Fungsi untuk menampilkan modal dan menyimpan ID yang akan dihapus
function openDeleteModal(id) {
  currentDeleteId = id;
  modal.style.display = "block";
}

// Fungsi untuk menyembunyikan modal
function closeDeleteModal() {
  modal.style.display = "none";
  currentDeleteId = null;
}

// Menangani klik tombol "Hapus" di dalam modal
confirmBtn.onclick = function() {
  if (currentDeleteId) {
    // Membuat form POST dinamis
    const form = document.createElement('form');
    form.method = 'POST';
    // Mengarahkan ke file proses hapus dengan ID di URL
    form.action = 'hapus_pesanan.php?id=' + currentDeleteId;
    
    // Menambahkan input tersembunyi 'confirm' agar logic di hapus_pesanan.php berjalan
    const confirmInput = document.createElement('input');
    confirmInput.type = 'hidden';
    confirmInput.name = 'confirm';
    confirmInput.value = '1';
    form.appendChild(confirmInput);
    
    // Menjalankan proses hapus
    document.body.appendChild(form);
    form.submit();
  }
}

// Menutup modal jika user klik di luar kotak modal
window.onclick = function(event) {
  if (event.target == modal) {
    closeDeleteModal();
  }
}
</script>
</body>
</html>