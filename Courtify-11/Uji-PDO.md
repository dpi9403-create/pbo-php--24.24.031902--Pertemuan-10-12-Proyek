# Catatan pengujian PDO

PHP 8.4.28 dan MariaDB 11.8.9. Jalankan php tests/cek.php pada database demo untuk mengulang uji. Data pengujian sementara dihapus otomatis.

Masukan yang dirangkai langsung ke teks SQL dapat mengubah cara perintah dibaca. ReservasiRepository menggunakan prepare() untuk struktur SQL dan execute() untuk mengirim nilai secara terpisah. Pencarian LOCATE memperlakukan masukan sebagai teks. Fungsi e() menangani karakter khusus HTML saat menampilkan hasil.

Hasil aktual. Prepared statements native aktif. Nama contoh D'Angga & <Tim> dengan penanda unik tersimpan utuh dan pencariannya menghasilkan tepat satu baris. Uji tarif, bentrok sebagian dan penuh, jam operasional, durasi nol, jadwal berurutan, perbedaan lapangan dan tanggal, perubahan serta penghapusan data juga lulus.

Batas pengujian. Ini adalah uji defensif versi PDO. Uji serangan pada versi rentan untuk butir 3 belum dilakukan. Gunakan demonstrasi lab terisolasi dari dosen untuk memperoleh dan melampirkan hasil pembanding yang sebenarnya.
