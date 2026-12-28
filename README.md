# 🌿 Wisata — Alun-Alun Majalengka

![PHP](https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-mysqli-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![Status](https://img.shields.io/badge/Status-Active%20Project-176b50?style=for-the-badge)

Aplikasi web informasi destinasi dan sistem pemesanan paket wisata **Alun-Alun Majalengka** yang dibangun menggunakan **PHP Native (`mysqli`)**, **HTML/CSS**, **JavaScript**, dan **Tailwind CSS**.

---

## ✨ Fitur Utama

* **Halaman Utama (`index.php`)**
  * *Hero section* dengan latar suasana Alun-Alun Majalengka dan navigasi cepat (*Beranda*, *Fasilitas Wisata*, *Paket Wisata*, *Gallery*, *Video Wisata*, dan *Daftar Pesanan*).
  * Informasi destinasi, fasilitas wisata (*Rumput Sintetis*, *Area Bermain Anak*, *Area Tempat Duduk*, *Tribun Penonton*), paket wisata, galeri kegiatan dinamis, serta embed video YouTube.
* **Form Pemesanan (`pemesanan.php`)**
  * Formulir input data pengunjung (*Nama Lengkap*, *No. HP*, *Email*, *Alamat*, *Paket Wisata*, dan *Jumlah Orang*).
  * Kalkulasi otomatis total biaya secara *real-time* di sisi browser sebelum dikirim.
* **Proses Simpan & Perbarui (`proses_simpan.php`)**
  * Validasi input dan perhitungan ulang total biaya di sisi server (`POST`) agar lebih aman.
  * Mendukung penambahan pesanan baru (`INSERT`) maupun pembaruan data pesanan (`UPDATE`).
* **Daftar & Kelola Pesanan (`data_pesanan.php`)**
  * Menampilkan seluruh data pesanan dalam tabel lengkap dengan notifikasi status (`success`, `updated`, `deleted`).
  * Konversi tampilan waktu `created_at` ke zona waktu **WIB (`Asia/Jakarta`)**.
  * Aksi **Edit** dan **Hapus** (dilengkapi modal konfirmasi sebelum penghapusan).
* **Edit & Hapus Pesanan (`edit_pesanan.php` & `hapus_pesanan.php`)**
  * Mengambil data berdasarkan `id` untuk diedit ulang atau dihapus secara permanen dari tabel `pesanan`.

---

## 🎫 Paket Wisata

| Nama Paket | Harga / Orang | Ringkasan |
| :--- | ---: | :--- |
| **Alun-Alun Majalengka By City Tour** | **Rp 275.000** | Menikmati keindahan dan suasana nyaman ruang terbuka di pusat kota. |
| **Alun-Alun Majalengka By Online Tour** | **Rp 350.000** | Eksplorasi aktivitas menarik, kuliner, dan momen seru bersama orang terdekat. |
| **Alun-Alun Majalengka By Group Tour** | **Rp 300.000** | Pilihan ramah kantong untuk bersantai dan berwisata bersama rombongan. |

---

## 📁 Struktur Proyek

```text
alunalun-majalengka/
├── index.php           # Halaman utama (profil, fasilitas, paket, galeri, video, CTA)
├── pemesanan.php       # Halaman formulir pemesanan paket wisata
├── proses_simpan.php   # Handler proses INSERT & UPDATE data pesanan
├── data_pesanan.php    # Halaman daftar pesanan & modal konfirmasi hapus
├── edit_pesanan.php    # Halaman form edit pesanan berdasarkan ID
├── hapus_pesanan.php   # Handler proses DELETE data pesanan
├── koneksi.php         # Konfigurasi koneksi database MySQLi
└── images/             # Aset gambar kegiatan, poster, dan latar hero
