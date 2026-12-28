<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: pemesanan.php');
    exit;
}

// Ambil data dari formulir
$id = (int)($_POST['id'] ?? 0);

$nama = trim($_POST['nama'] ?? '');
$hp = trim($_POST['hp'] ?? '');
$email = trim($_POST['email'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$paket = $_POST['paket'] ?? '';
$jumlah = (int)($_POST['jumlah_orang'] ?? 1);

// Daftar harga paket
$daftar_paket = [
    'Alun-Alun Majalengka By City Tour' => 275000,
    'Alun-Alun Majalengka By Online Tour' => 350000,
    'Alun-Alun Majalengka By Group Tour' => 300000
];

// Validasi data
if (
    $nama === '' ||
    $hp === '' ||
    !isset($daftar_paket[$paket]) ||
    $jumlah < 1
) {
    die('Data pesanan tidak valid.');
}

// Hitung total di server
$total = $daftar_paket[$paket] * $jumlah;

try {

    if ($id > 0) {

        // Pastikan pesanan yang akan diedit tersedia
        $cek = $mysqli->prepare(
            "SELECT id FROM pesanan WHERE id = ?"
        );
        $cek->bind_param("i", $id);
        $cek->execute();

        if (!$cek->get_result()->fetch_assoc()) {
            die('Pesanan yang akan diedit tidak ditemukan.');
        }

        // UPDATE: memperbarui pesanan lama
        $stmt = $mysqli->prepare(
            "UPDATE pesanan
             SET nama = ?,
                 no_hp = ?,
                 email = ?,
                 alamat = ?,
                 paket = ?,
                 jumlah_orang = ?,
                 total = ?
             WHERE id = ?"
        );
        
        $stmt->bind_param(
            "sssssiii",
            $nama,
            $hp,
            $email,
            $alamat,
            $paket,
            $jumlah,
            $total,
            $id
        );

        $stmt->execute();

        header('Location: data_pesanan.php?msg=updated');
        exit;

    } else {

        // INSERT: menambahkan pesanan baru
        $stmt = $mysqli->prepare(
            "INSERT INTO pesanan
             (nama, no_hp, email, alamat, paket, jumlah_orang, total)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssssii",
            $nama,
            $hp,
            $email,
            $alamat,
            $paket,
            $jumlah,
            $total
        );

        $stmt->execute();

        header('Location: data_pesanan.php?msg=success');
        exit;
    }

} catch (mysqli_sql_exception $e) {
    die('Gagal menyimpan pesanan: ' . htmlspecialchars($e->getMessage()));
}