<?php
class ReservasiController
{
    public function __construct(private ReservasiRepository $repo) {}

    public function daftar(): void
    {
        $judul = 'Jadwal lapangan';
        $q = trim((string)($_GET['q'] ?? ''));
        $daftar = $this->repo->semua($q);
        $lapangan = $this->repo->lapangan();
        $edit = $this->repo->satu((int)($_GET['id'] ?? 0));
        require __DIR__.'/../views/reservasi.php';
    }

    public function simpan(): void
    {
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->repo->ubah($id, $_POST);
            kembali('Reservasi diperbarui.');
        }
        $this->repo->tambah($_POST);
        kembali('Reservasi ditambahkan.');
    }

    public function hapus(): void
    {
        $this->repo->hapus((int)($_POST['id'] ?? 0));
        kembali('Reservasi dihapus.');
    }
}
