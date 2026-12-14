<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
require __DIR__.'/src/Database.php';
require __DIR__.'/models/ReservasiRepository.php';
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
    require __DIR__.'/src/Router.php';
    require __DIR__.'/controllers/ReservasiController.php';
    require __DIR__.'/controllers/JadwalController.php';
    $reservasi = new ReservasiController($repo);
    $jadwal = new JadwalController($repo);
    $router = new Router();
    $router->get('reservasi', [$reservasi, 'daftar']);
    $router->get('jadwal', [$jadwal, 'tampil']);
    $router->post('simpan', [$reservasi, 'simpan']);
    $router->post('hapus', [$reservasi, 'hapus']);
    $router->jalankan($method, $r);
} catch (DomainException $e) {
    kembali($e->getMessage());
} catch (PDOException $e) {
    http_response_code(500);
    echo $e->getCode() === '23000' ? 'Data masih terhubung dengan reservasi.' :
        'Periksa layanan MySQL, konfigurasi koneksi dan impor courtify.sql.';
}
