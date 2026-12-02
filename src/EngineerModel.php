<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data engineer (tabel Fase 3: software/electrical/mechanical_engineer).
 * Setiap member hanya boleh memiliki satu subclass engineer (dijaga trigger cek_disjoint).
 */
final class EngineerModel
{
    public const TYPES = ['software', 'electrical', 'mechanical'];

    /** @return array<string, array<int, array<string, mixed>>> */
    public static function allGrouped(?string $proyekId = null): array
    {
        $result = [];
        foreach (self::TYPES as $t) {
            $sql = "SELECT '%s' AS type, e.nim, e.keahlian, m.nama, d.namadivisi
                    FROM %s_engineer e
                    LEFT JOIN member m ON m.nim = e.nim
                    LEFT JOIN divisi d ON d.divisi_id = m.divisi_id";
            $params = [];
            if ($proyekId !== null) {
                $sql .= ' WHERE e.nim IN (SELECT nim FROM penugasan WHERE proyek_id = :pid)';
                $params[':pid'] = $proyekId;
            }
            $sql .= ' ORDER BY m.nama, e.nim';
            $stmt = Database::pdo()->prepare(sprintf($sql, $t, $t));
            $stmt->execute($params);
            $result[$t] = $stmt->fetchAll();
        }
        return $result;
    }

    /** @return array<int, array<string, string>> member yang belum jadi engineer. */
    public static function availableMembers(): array
    {
        $sql = 'SELECT m.nim, m.nama FROM member m
                WHERE m.nim NOT IN (
                    SELECT nim FROM software_engineer
                    UNION SELECT nim FROM electrical_engineer
                    UNION SELECT nim FROM mechanical_engineer
                ) ORDER BY m.nama, m.nim';
        return Database::pdo()->query($sql)->fetchAll();
    }

    /** @return array{type:string, nim:string, keahlian:string}|null */
    public static function find(string $type, string $nim): ?array
    {
        if (!in_array($type, self::TYPES, true)) {
            return null;
        }
        $stmt = Database::pdo()->prepare("SELECT :type AS type, nim, keahlian FROM {$type}_engineer WHERE nim = :nim");
        $stmt->execute([':type' => $type, ':nim' => $nim]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $type, string $nim, string $keahlian): bool
    {
        $stmt = Database::pdo()->prepare("INSERT INTO {$type}_engineer (nim, keahlian) VALUES (:nim, :keahlian)");
        return $stmt->execute([':nim' => $nim, ':keahlian' => $keahlian]);
    }

    public static function update(string $type, string $nim, string $keahlian): bool
    {
        $stmt = Database::pdo()->prepare("UPDATE {$type}_engineer SET keahlian = :keahlian WHERE nim = :nim");
        return $stmt->execute([':keahlian' => $keahlian, ':nim' => $nim]);
    }

    public static function delete(string $type, string $nim): bool
    {
        $stmt = Database::pdo()->prepare("DELETE FROM {$type}_engineer WHERE nim = :nim");
        return $stmt->execute([':nim' => $nim]);
    }

    private function __construct()
    {
    }
}
