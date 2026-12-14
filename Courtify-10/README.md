# Courtify — Sistem Reservasi Lapangan Olahraga Berbasis Web

## Narasi kebutuhan

Pengelola pusat olahraga menerima pesanan lapangan futsal, badminton, dan padel melalui pesan singkat. Saat dua pelanggan menghubungi petugas yang berbeda, keduanya terkadang memperoleh jadwal yang sama. Petugas juga harus menghitung biaya secara manual karena setiap lapangan memiliki tarif sewa yang berbeda.

Courtify membantu admin mencatat nama pemesan, lapangan, tanggal bermain, jam mulai, serta durasi sewa. Pusat olahraga buka pukul 08.00 hingga 22.00. Pemesanan dilakukan dalam satuan jam penuh. Sebelum menyimpan reservasi, sistem memeriksa apakah jadwal bertabrakan dengan pesanan lain pada lapangan dan tanggal yang sama. Sistem menghitung biaya dengan mengalikan tarif per jam dan durasi sewa.

Sebagai contoh, Siti menyewa lapangan Futsal A dari pukul 16.00 hingga 18.00. Andi dapat menggunakan lapangan tersebut mulai pukul 18.00 atau memilih lapangan lain pada pukul 17.00. Admin dapat mencari, memperbaiki, dan menghapus data reservasi. Untuk membantu pelanggan memilih waktu, admin dapat melihat daftar jam kosong setiap lapangan pada tanggal tertentu.

## Analisis kata benda

| Kata benda | Model | Alasan |
|---|---|---|
| Petugas, admin | Admin | Mengelola daftar lapangan |
| Pelanggan | Pemesan | Membuat reservasi |
| Admin dan pemesan | Pengguna | Kelas abstrak yang memuat nama bersama |
| Lapangan | Lapangan | Memiliki tarif dan jadwal |
| Pesanan | Reservasi | Menghubungkan pemesan, lapangan dan waktu |
| Futsal, badminton, padel | Jenis lapangan | Tidak memerlukan perilaku khusus |
| Jam, durasi, tarif | Atribut | Data untuk memeriksa jadwal dan biaya |
| Biaya | Hasil total() | Dihitung dari durasi dan tarif |
| Tanggal | Atribut database | Demo awal memodelkan satu hari |

![Diagram UML](Diagram.png)

Generalisasi menghubungkan Admin dan Pemesan dengan Pengguna. Lapangan merealisasikan interface DapatDisewa. Wajik kosong di sisi Admin menunjukkan agregasi karena lapangan dapat tetap ada ketika admin berganti. Setiap reservasi menghubungkan satu pemesan dengan satu lapangan.

Buka Diagram.drawio di https://app.diagrams.net untuk menyunting. Jalankan `php index.php` dengan PHP 8.1+. Demo satu hari menguji biaya, bentrok dan jadwal berurutan. Versi database menambahkan tanggal. Salin hanya editor/Praktikum.php ke Cek Otomatis sesuai soal Siswa dan Kelas.
