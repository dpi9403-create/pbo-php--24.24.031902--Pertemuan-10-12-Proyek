<?php
class Siswa
{
    public function __construct(private string $nis, private string $nama) {}

    public function getNama(): string
    {
        return $this->nama;
    }
}

class Kelas
{
    private array $siswa = [];

    public function __construct(private string $nama) {}

    public function tambahSiswa(Siswa $s): void
    {
        $this->siswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->siswa);
    }

    public function daftarNama(): array
    {
        return array_map(fn(Siswa $s) => $s->getNama(), $this->siswa);
    }
}
