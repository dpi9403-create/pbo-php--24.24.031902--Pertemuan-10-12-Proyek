<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
require __DIR__.'/src/Database.php';
require __DIR__.'/src/ReservasiRepository.php';
require __DIR__.'/src/helpers.php';
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$r = (string)($_GET['r'] ?? 'reservasi');
$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST' && !hash_equals($_SESSION['token'], (string)($_POST['token'] ?? ''))) {
    http_response_code(403);
    exit('Sesi tidak valid. Muat ulang halaman.');
}
try {
    $repo = new ReservasiRepository(Database::buka());
    if ($method === 'POST' && $r === 'simpan') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $repo->ubah($id, $_POST);
            kembali('Reservasi diperbarui.');
        }
        $repo->tambah($_POST);
        kembali('Reservasi ditambahkan.');
    }
    if ($method === 'POST' && $r === 'hapus') {
        $repo->hapus((int)($_POST['id'] ?? 0));
        kembali('Reservasi dihapus.');
    }
    $judul = 'Jadwal lapangan';
    $q = trim((string)($_GET['q'] ?? ''));
    $daftar = $repo->semua($q);
    $lapangan = $repo->lapangan();
    $edit = $repo->satu((int)($_GET['id'] ?? 0));
    require __DIR__.'/views/reservasi.php';
} catch (DomainException $e) {
    kembali($e->getMessage());
} catch (PDOException $e) {
    http_response_code(500);
    echo $e->getCode() === '23000' ? 'Data masih terhubung dengan reservasi.' :
        'Periksa layanan MySQL, konfigurasi koneksi dan impor courtify.sql.';
}
