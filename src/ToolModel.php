<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data alat (tabel Fase 3: alat) — peralatan dalam fasilitas.
 */
final class ToolModel
{
    public static function all(): array
    {
        $sql = 'SELECT a.alat_id, a.namaalat, a.fasilitas_id, f.namafasilitas
                FROM alat a
                LEFT JOIN fasilitas f ON f.fasilitas_id = a.fasilitas_id
                ORDER BY a.alat_id';
        return Database::pdo()->query($sql)->fetchAll();
    }

    public static function find(string $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT alat_id, namaalat, fasilitas_id FROM alat WHERE alat_id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $id, string $nama, string $fasilitasId): bool
    {
        $stmt = Database::pdo()->prepare('INSERT INTO alat (alat_id, namaalat, fasilitas_id) VALUES (:id, :nama, :fid)');
        return $stmt->execute([':id' => $id, ':nama' => $nama, ':fid' => $fasilitasId]);
    }

    public static function update(string $id, string $nama, string $fasilitasId): bool
    {
        $stmt = Database::pdo()->prepare('UPDATE alat SET namaalat = :nama, fasilitas_id = :fid WHERE alat_id = :id');
        return $stmt->execute([':nama' => $nama, ':fid' => $fasilitasId, ':id' => $id]);
    }

    public static function delete(string $id): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM alat WHERE alat_id = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function __construct()
    {
    }
}
