<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data member (tabel Fase 3: member) beserta divisi dan mentornya.
 */
final class MemberModel
{
    public static function all(): array
    {
        $sql = 'SELECT m.nim, m.nama, m.tanggalgabung, m.nohp, m.divisi_id, m.nim_mentor,
                       d.namadivisi, mm.nama AS nama_mentor
                FROM member m
                LEFT JOIN divisi d ON d.divisi_id = m.divisi_id
                LEFT JOIN member mm ON mm.nim = m.nim_mentor
                ORDER BY m.nim';
        return Database::pdo()->query($sql)->fetchAll();
    }

    /** Daftar member dalam cakupan proyek pemimpin (kolom nohp disembunyikan).
     *  $proyekId null = admin (semua member, termasuk nohp). */
    public static function allForScope(?string $proyekId): array
    {
        if ($proyekId === null) {
            return self::all();
        }
        $sql = 'SELECT DISTINCT m.nim, m.nama, m.tanggalgabung, m.divisi_id, m.nim_mentor,
                       d.namadivisi, mm.nama AS nama_mentor
                FROM member m
                JOIN penugasan p ON p.nim = m.nim AND p.proyek_id = :pid
                LEFT JOIN divisi d ON d.divisi_id = m.divisi_id
                LEFT JOIN member mm ON mm.nim = m.nim_mentor
                ORDER BY m.nim';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute([':pid' => $proyekId]);
        return $stmt->fetchAll();
    }

    public static function find(string $nim): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT nim, nama, tanggalgabung, nohp, divisi_id, nim_mentor FROM member WHERE nim = :nim'
        );
        $stmt->execute([':nim' => $nim]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Pencarian + filter member. Hanya parameter yang diisi yang diterapkan,
     * semua nilai disisipkan lewat prepared statement (tanpa konkatenasi input).
     * $q: cari pada nim / nama. $divisi: kode divisi. $peran: software/electrical/mechanical/none.
     */
    public static function search(string $q, string $divisi, string $peran): array
    {
        $sql = 'SELECT m.nim, m.nama, m.tanggalgabung, m.nohp, m.divisi_id, m.nim_mentor,
                       d.namadivisi, mm.nama AS nama_mentor
                FROM member m
                LEFT JOIN divisi d ON d.divisi_id = m.divisi_id
                LEFT JOIN member mm ON mm.nim = m.nim_mentor
                WHERE 1 = 1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (m.nim ILIKE :q OR m.nama ILIKE :q)';
            $params[':q'] = '%' . $q . '%';
        }
        if ($divisi !== '') {
            $sql .= ' AND m.divisi_id = :divisi';
            $params[':divisi'] = $divisi;
        }
        if ($peran === 'none') {
            $sql .= ' AND m.nim NOT IN (
                        SELECT nim FROM software_engineer
                        UNION SELECT nim FROM electrical_engineer
                        UNION SELECT nim FROM mechanical_engineer)';
        } elseif (in_array($peran, ['software', 'electrical', 'mechanical'], true)) {
            $sql .= ' AND m.nim IN (SELECT nim FROM ' . $peran . '_engineer)';
        }
        $sql .= ' ORDER BY m.nim';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(
        string $nim,
        string $nama,
        string $tanggal,
        ?string $nohp,
        string $divisiId,
        ?string $mentor
    ): bool {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO member (nim, nama, tanggalgabung, nohp, divisi_id, nim_mentor)
             VALUES (:nim, :nama, :tanggal, :nohp, :divisi, :mentor)'
        );
        return $stmt->execute([
            ':nim' => $nim, ':nama' => $nama, ':tanggal' => $tanggal,
            ':nohp' => $nohp ?: null, ':divisi' => $divisiId, ':mentor' => $mentor ?: null,
        ]);
    }

    public static function update(
        string $nim,
        string $nama,
        string $tanggal,
        ?string $nohp,
        string $divisiId,
        ?string $mentor
    ): bool {
        $stmt = Database::pdo()->prepare(
            'UPDATE member SET nama = :nama, tanggalgabung = :tanggal, nohp = :nohp,
                    divisi_id = :divisi, nim_mentor = :mentor
             WHERE nim = :nim'
        );
        return $stmt->execute([
            ':nama' => $nama, ':tanggal' => $tanggal, ':nohp' => $nohp ?: null,
            ':divisi' => $divisiId, ':mentor' => $mentor ?: null, ':nim' => $nim,
        ]);
    }

    public static function delete(string $nim): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM member WHERE nim = :nim');
        return $stmt->execute([':nim' => $nim]);
    }

    private function __construct()
    {
    }
}
