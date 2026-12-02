<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data fasilitas (tabel Fase 3: fasilitas) — master data inventaris.
 */
final class FacilityModel
{
    public static function all(): array
    {
        return Database::pdo()->query(
            'SELECT fasilitas_id, namafasilitas FROM fasilitas ORDER BY fasilitas_id'
        )->fetchAll();
    }

    public static function find(string $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT fasilitas_id, namafasilitas FROM fasilitas WHERE fasilitas_id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $id, string $nama): bool
    {
        $stmt = Database::pdo()->prepare('INSERT INTO fasilitas (fasilitas_id, namafasilitas) VALUES (:id, :nama)');
        return $stmt->execute([':id' => $id, ':nama' => $nama]);
    }

    public static function update(string $id, string $nama): bool
    {
        $stmt = Database::pdo()->prepare('UPDATE fasilitas SET namafasilitas = :nama WHERE fasilitas_id = :id');
        return $stmt->execute([':nama' => $nama, ':id' => $id]);
    }

    public static function delete(string $id): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM fasilitas WHERE fasilitas_id = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function __construct()
    {
    }
}
