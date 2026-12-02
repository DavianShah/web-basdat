<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data sponsor (tabel Fase 3: sponsor) — master data global.
 */
final class SponsorModel
{
    public static function all(): array
    {
        return Database::pdo()->query(
            'SELECT sponsor_id, namasponsor FROM sponsor ORDER BY sponsor_id'
        )->fetchAll();
    }

    public static function find(string $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT sponsor_id, namasponsor FROM sponsor WHERE sponsor_id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $id, string $nama): bool
    {
        $stmt = Database::pdo()->prepare('INSERT INTO sponsor (sponsor_id, namasponsor) VALUES (:id, :nama)');
        return $stmt->execute([':id' => $id, ':nama' => $nama]);
    }

    public static function update(string $id, string $nama): bool
    {
        $stmt = Database::pdo()->prepare('UPDATE sponsor SET namasponsor = :nama WHERE sponsor_id = :id');
        return $stmt->execute([':nama' => $nama, ':id' => $id]);
    }

    public static function delete(string $id): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM sponsor WHERE sponsor_id = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function __construct()
    {
    }
}
