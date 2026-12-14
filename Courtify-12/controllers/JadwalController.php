<?php
class JadwalController
{
    public function __construct(private ReservasiRepository $repo) {}

    public function tampil(): void
    {
        $judul = 'Jam kosong';
        $tanggal = (string)($_GET['tanggal'] ?? date('Y-m-d'));
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $tanggal);
        if (!$d || $d->format('Y-m-d') !== $tanggal) throw new DomainException('Tanggal tidak valid.');
        $lapangan = $this->repo->lapangan();
        $terisi = [];
        foreach ($this->repo->semua() as $r) {
            if ($r['tanggal'] !== $tanggal) continue;
            for ($j=$r['jam']; $j<$r['jam']+$r['durasi']; $j++) {
                $terisi[$r['lapangan_id']][$j] = true;
            }
        }
        require __DIR__.'/../views/jadwal.php';
    }
}
