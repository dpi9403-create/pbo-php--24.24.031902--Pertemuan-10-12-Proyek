<?php
require __DIR__.'/src/Model.php';
if (PHP_SAPI !== 'cli') header('Content-Type: text/plain; charset=utf-8');
$admin = new Admin('Dina');
$admin->kelola(new Lapangan('Futsal A', 100000));
$l = $admin->daftar()[0];
$siti = new Pemesan('Siti');
$andi = new Pemesan('Andi');
$r = $siti->pesan($l, 16, 2);
echo "Siti | Futsal A | 16.00-18.00 | Rp", number_format($r->total(),0,',','.'), PHP_EOL;
try {
    $andi->pesan($l, 17, 1);
} catch (DomainException $e) {
    echo "Andi | 17.00 | ", $e->getMessage(), PHP_EOL;
}
$andi->pesan($l, 18, 1);
echo "Andi | 18.00-19.00 | Berhasil", PHP_EOL;
