# Courtify — Pertemuan 12

Sistem reservasi lapangan olahraga berbasis web untuk simulasi petugas. Belum tersedia login. Gunakan untuk demo lokal dengan data contoh.

![Reservasi](Tampilan.png)

## Instalasi Laragon

1. Ekstrak folder Courtify-12 ke C:\laragon\www dan pastikan langsung berisi index.php. Aktifkan Apache dan MySQL dengan Start All. Gunakan PHP 8.1+ dengan pdo_mysql.
2. Buka Terminal Laragon. Jalankan tiap perintah secara terpisah.

```bat
cd C:\laragon\www\Courtify-12
mysql -u root < courtify.sql
php tests/cek.php
```

Alternatif impor melalui HeidiSQL dengan membuka dan menjalankan courtify.sql. Impor sekali ke database baru. Skrip membuat courtify12 beserta tiga reservasi contoh pada tanggal impor. Pengaturan awal di src/Database.php adalah 127.0.0.1 port 3306, root tanpa kata sandi. Sesuaikan variabel lingkungan DB_HOST, DB_PORT, DB_USER dan DB_PASS bila perlu. Hindari menyimpan kata sandi di GitHub.

3. Buka http://localhost/Courtify-12/. Tidak perlu Composer. Gunakan tanggal impor saat mencoba data contoh.

## Struktur

Router di src/Router.php memilih controller berdasarkan HTTP dan parameter r. Model di models/ReservasiRepository.php memproses transaksi. Folder views memakai fungsi e() yang memanggil htmlspecialchars untuk setiap nilai dinamis HTML.

| Metode | Rute | Controller |
|---|---|---|
| GET | ?r=reservasi | ReservasiController::daftar |
| GET | ?r=reservasi&id=1 | ReservasiController::daftar untuk formulir ubah |
| POST | ?r=simpan | ReservasiController::simpan |
| POST | ?r=hapus | ReservasiController::hapus |
| GET | ?r=jadwal | JadwalController::tampil |

![Jam kosong](Jadwal.png)

Tabel pengguna memuat admin dan data pemesan tamu per transaksi. Lapangan menyimpan tarif per jam dan admin pengelola. Reservasi menyimpan tanggal, jam, durasi, tarif serta referensi ke lapangan dan pemesan. Pada hari dan lapangan sama, dua jadwal bentrok jika awal sesi pertama lebih kecil daripada akhir sesi kedua dan sebaliknya. Jam operasional 08.00 hingga 22.00 WIB dalam satuan jam penuh. Transaksi PDO mengunci baris lapangan sebelum pemeriksaan. Tarif diambil dari database.

## Demo kelas

Coba pesan Futsal A pada tanggal impor pukul 17.00. Sistem menolak karena Siti sudah memesan 16.00–18.00. Ganti ke 18.00 selama dua jam. Total Rp200.000. Cari nama pemesan, ubah durasinya menjadi satu jam dan cek perubahan menjadi Rp100.000. Hapus data demo.
