<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data kompetisi (tabel Fase 3: kompetisi) — master data global.
 */
final class CompetitionModel
{
    public static function all(): array
    {
        return Database::pdo()->query(
            'SELECT kompetisi_id, namakompetisi, tanggalkompetisi FROM kompetisi ORDER BY kompetisi_id'
        )->fetchAll();
    }

    public static function find(string $id): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT kompetisi_id, namakompetisi, tanggalkompetisi FROM kompetisi WHERE kompetisi_id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $id, string $nama, string $tanggal): bool
    {
        $stmt = Database::pdo()->prepare('INSERT INTO kompetisi (kompetisi_id, namakompetisi, tanggalkompetisi) VALUES (:id, :nama, :tanggal)');
        return $stmt->execute([':id' => $id, ':nama' => $nama, ':tanggal' => $tanggal]);
    }

    public static function update(string $id, string $nama, string $tanggal): bool
    {
        $stmt = Database::pdo()->prepare('UPDATE kompetisi SET namakompetisi = :nama, tanggalkompetisi = :tanggal WHERE kompetisi_id = :id');
        return $stmt->execute([':nama' => $nama, ':tanggal' => $tanggal, ':id' => $id]);
    }

    public static function delete(string $id): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM kompetisi WHERE kompetisi_id = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function __construct()
    {
    }
}
