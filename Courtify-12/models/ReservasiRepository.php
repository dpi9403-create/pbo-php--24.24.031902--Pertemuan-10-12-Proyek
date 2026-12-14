<?php
class ReservasiRepository
{
    public function __construct(private PDO $db) {}

    private function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function lapangan(): array
    {
        return $this->query('SELECT * FROM lapangan ORDER BY id')->fetchAll();
    }

    public function semua(string $q = ''): array
    {
        return $this->query("SELECT r.*, p.nama AS pemesan, l.nama AS lapangan
            FROM reservasi r JOIN pengguna p ON r.pemesan_id=p.id
            JOIN lapangan l ON r.lapangan_id=l.id
            WHERE LOCATE(?,p.nama)>0 OR LOCATE(?,l.nama)>0 ORDER BY tanggal DESC,jam",
            [$q,$q])->fetchAll();
    }

    public function satu(int $id): ?array
    {
        return $this->query('SELECT r.*, p.nama AS pemesan FROM reservasi r
            JOIN pengguna p ON r.pemesan_id=p.id WHERE r.id=?', [$id])->fetch() ?: null;
    }

    public function tambah(array $data): int
    {
        return $this->simpan(0, $data);
    }

    public function ubah(int $id, array $data): void
    {
        if ($id < 1) throw new DomainException('ID tidak valid.');
        $this->simpan($id, $data);
    }

    private function simpan(int $id, array $data): int
    {
        $nama = trim($data['pemesan'] ?? '');
        $tgl = $data['tanggal'] ?? '';
        $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $tgl);
        if (!$tanggal || $tanggal->format('Y-m-d') !== $tgl || $tgl < '1000-01-01'
            || !preg_match('/^.{1,100}$/uD', $nama)) {
            throw new DomainException('Periksa nama dan tanggal.');
        }
        $l = filter_var($data['lapangan_id'] ?? '', FILTER_VALIDATE_INT);
        $jam = filter_var($data['jam'] ?? '', FILTER_VALIDATE_INT);
        $d = filter_var($data['durasi'] ?? '', FILTER_VALIDATE_INT);
        if (!$l || $jam < 8 || $d < 1 || $jam + $d > 22) {
            throw new DomainException('Gunakan jam penuh antara 08.00 dan 22.00.');
        }
        $this->db->beginTransaction();
        try {
            // Kunci lapangan tujuan agar dua petugas tidak memesan slot yang sama.
            $tarif = $this->query('SELECT tarif FROM lapangan WHERE id=? FOR UPDATE',[$l])->fetchColumn();
            if ($tarif === false) throw new DomainException('Lapangan tidak ditemukan.');
            $bentrok = $this->query('SELECT id FROM reservasi WHERE lapangan_id=? AND tanggal=?
                AND id<>? AND jam < ? AND jam+durasi > ? FOR UPDATE', [$l,$tgl,$id,$jam+$d,$jam]);
            if ($bentrok->fetchColumn()) throw new DomainException('Jadwal bentrok. Pilih waktu atau lapangan lain.');
            $lama = $id ? $this->satu($id) : null;
            if ($id && !$lama) throw new DomainException('Reservasi tidak ditemukan.');
            // Pencatatan tamu per transaksi agar nama yang sama tidak disatukan.
            if ($id) {
                $this->query('UPDATE pengguna SET nama=? WHERE id=?',[$nama,$lama['pemesan_id']]);
                $this->query('UPDATE reservasi SET lapangan_id=?,tanggal=?,jam=?,durasi=?,tarif=? WHERE id=?',
                    [$l,$tgl,$jam,$d,$tarif,$id]);
            } else {
                $this->query("INSERT INTO pengguna(nama,peran) VALUES (?,'pemesan')",[$nama]);
                $p = $this->db->lastInsertId();
                $this->query('INSERT INTO reservasi(pemesan_id,lapangan_id,tanggal,jam,durasi,tarif)
                    VALUES (?,?,?,?,?,?)',[$p,$l,$tgl,$jam,$d,$tarif]);
                $id = (int)$this->db->lastInsertId();
            }
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function hapus(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $p = $this->query('SELECT pemesan_id FROM reservasi WHERE id=? FOR UPDATE',[$id])->fetchColumn();
            if (!$p) throw new DomainException('Reservasi tidak ditemukan.');
            $this->query('DELETE FROM reservasi WHERE id=?',[$id]);
            $this->query("DELETE FROM pengguna WHERE id=? AND peran='pemesan'
                AND NOT EXISTS (SELECT 1 FROM reservasi WHERE pemesan_id=?)",[$p,$p]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
