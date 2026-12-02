<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data divisi (tabel Fase 3: divisi) — master data global.
 */
final class DivisionModel
{
    public static function all(): array
    {
        return Database::pdo()->query(
            'SELECT divisi_id, namadivisi FROM divisi ORDER BY divisi_id'
        )->fetchAll();
    }

    public static function find(string $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT divisi_id, namadivisi FROM divisi WHERE divisi_id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $id, string $nama): bool
    {
        $stmt = Database::pdo()->prepare('INSERT INTO divisi (divisi_id, namadivisi) VALUES (:id, :nama)');
        return $stmt->execute([':id' => $id, ':nama' => $nama]);
    }

    public static function update(string $id, string $nama): bool
    {
        $stmt = Database::pdo()->prepare('UPDATE divisi SET namadivisi = :nama WHERE divisi_id = :id');
        return $stmt->execute([':nama' => $nama, ':id' => $id]);
    }

    public static function delete(string $id): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM divisi WHERE divisi_id = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function __construct()
    {
    }
}
