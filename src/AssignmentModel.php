<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data penugasan (tabel Fase 3: penugasan) — member ditugaskan ke proyek.
 */
final class AssignmentModel
{
    public static function all(): array
    {
        $sql = 'SELECT a.nim, a.proyek_id, a.role, a.tanggalproyek,
                       m.nama, p.namaproyek
                FROM penugasan a
                LEFT JOIN member m ON m.nim = a.nim
                LEFT JOIN proyek p ON p.proyek_id = a.proyek_id
                ORDER BY a.tanggalproyek DESC, m.nama';
        return Database::pdo()->query($sql)->fetchAll();
    }

    public static function find(string $nim, string $proyekId): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT nim, proyek_id, role, tanggalproyek FROM penugasan WHERE nim = :nim AND proyek_id = :pid');
        $stmt->execute([':nim' => $nim, ':pid' => $proyekId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $nim, string $proyekId, string $role, string $tanggal): bool
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO penugasan (nim, proyek_id, role, tanggalproyek) VALUES (:nim, :pid, :role, :tanggal)'
        );
        return $stmt->execute([':nim' => $nim, ':pid' => $proyekId, ':role' => $role, ':tanggal' => $tanggal]);
    }

    public static function update(string $nim, string $proyekId, string $role, string $tanggal): bool
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE penugasan SET role = :role, tanggalproyek = :tanggal WHERE nim = :nim AND proyek_id = :pid'
        );
        return $stmt->execute([':role' => $role, ':tanggal' => $tanggal, ':nim' => $nim, ':pid' => $proyekId]);
    }

    public static function delete(string $nim, string $proyekId): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM penugasan WHERE nim = :nim AND proyek_id = :pid');
        return $stmt->execute([':nim' => $nim, ':pid' => $proyekId]);
    }

    private function __construct()
    {
    }
}
