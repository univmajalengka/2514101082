<?php
// hapus_pesanan.php
require 'koneksi.php';
$id = (int) ($_GET['id'] ?? 0);
if (!$id) { header('Location: data_pesanan.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $stmt = $mysqli->prepare('DELETE FROM pesanan WHERE id=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: data_pesanan.php?msg=deleted');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Hapus Pesanan</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
  <div class="max-w-xl mx-auto py-20 px-4">
    <div class="bg-white p-6 rounded shadow">
      <h2 class="text-xl font-bold mb-4">Konfirmasi Hapus</h2>
      <p>Apakah Anda yakin ingin menghapus pesanan dengan ID <?php echo $id; ?>?</p>
      <form method="post" class="mt-4 flex gap-3 justify-end">
        <a href="data_pesanan.php" class="px-4 py-2 rounded border">Batal</a>
        <button name="confirm" value="1" class="px-4 py-2 rounded bg-red-600 text-white">Hapus</button>
      </form>
    </div>
  </div>
</body>
</html>