<?php
if (PHP_SAPI !== 'cli') exit;
require __DIR__.'/../src/Database.php';
require __DIR__.'/../models/ReservasiRepository.php';
function cek(bool $ok, string $pesan): void
{
    if (!$ok) throw new RuntimeException($pesan);
    echo "OK - $pesan\n";
}
$db = Database::buka();
$r = new ReservasiRepository($db);
$data = ['pemesan'=>"D'Angga & <Tim> ".bin2hex(random_bytes(4)), 'lapangan_id'=>1,
         'tanggal'=>'2098-08-22','jam'=>16,'durasi'=>2];
$ids = [];
try {
    cek(!$db->getAttribute(PDO::ATTR_EMULATE_PREPARES), 'PDO native');
    $ids[] = $id = $r->tambah($data);
    cek(count($r->semua($data['pemesan']))===1 && $r->satu($id)['pemesan']===$data['pemesan'],'Nama bertanda petik');
    cek($r->satu($id)['tarif']*2===200000,'Tarif Futsal A');
    foreach ([[15,2],[16,2],[17,1],[7,1],[21,2],[9,0]] as [$j,$d]) {
        try {
            $ids[] = $r->tambah(['jam'=>$j,'durasi'=>$d]+$data);
            throw new RuntimeException('Seharusnya ditolak');
        } catch (DomainException $e) { echo "OK - Ditolak ($j, $d)\n"; }
    }
    $ids[] = $r->tambah(['jam'=>18]+$data);
    $ids[] = $r->tambah(['lapangan_id'=>2]+$data);
    $ids[] = $r->tambah(['tanggal'=>'2098-08-23']+$data);
    cek(count($ids)===4,'Berurutan, beda lapangan, beda hari');
    $r->ubah($id,['durasi'=>1]+$data);
    cek((int)$r->satu($id)['durasi']===1,'Ubah');
} finally {
    foreach ($ids as $nomor) $r->hapus($nomor);
}
cek(!$r->satu($id),'Hapus');
