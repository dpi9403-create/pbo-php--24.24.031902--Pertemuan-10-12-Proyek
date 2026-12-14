<?php
abstract class Pengguna
{
    public function __construct(public readonly string $nama) {}
}

class Admin extends Pengguna
{
    private array $lapangan = [];

    public function kelola(Lapangan $l): void
    {
        $this->lapangan[$l->nama] = $l;
    }

    public function daftar(): array
    {
        return array_values($this->lapangan);
    }
}

class Pemesan extends Pengguna
{
    public function pesan(Lapangan $l, int $jam, int $durasi): Reservasi
    {
        return $l->pesan($this, $jam, $durasi);
    }
}

interface DapatDisewa
{
    public function tersedia(int $jam, int $durasi): bool;
}

class Lapangan implements DapatDisewa
{
    private array $jadwal = [];

    public function __construct(public readonly string $nama, public readonly int $tarif) {}

    public function tersedia(int $jam, int $durasi): bool
    {
        if ($jam < 8 || $durasi < 1 || $jam + $durasi > 22) return false;
        foreach ($this->jadwal as $r) {
            if ($jam < $r->jam + $r->durasi && $r->jam < $jam + $durasi) return false;
        }
        return true;
    }

    public function pesan(Pemesan $p, int $jam, int $durasi): Reservasi
    {
        if (!$this->tersedia($jam, $durasi)) throw new DomainException('Jadwal tidak tersedia.');
        return $this->jadwal[] = new Reservasi($p, $this, $jam, $durasi);
    }
}

class Reservasi
{
    public function __construct(
        public readonly Pemesan $pemesan,
        public readonly Lapangan $lapangan,
        public readonly int $jam,
        public readonly int $durasi
    ) {}

    public function total(): int
    {
        return $this->durasi * $this->lapangan->tarif;
    }
}
