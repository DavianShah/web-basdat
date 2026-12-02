<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data proyek (tabel Fase 3: proyek) dan daftar proyek milik pemimpin.
 */
final class ProjectModel
{
    /** @return array<int, array<string, mixed>> */
    public static function all(): array
    {
        $sql = 'SELECT p.proyek_id, p.namaproyek, p.kompetisi_id, k.namakompetisi, k.tanggalkompetisi
                FROM proyek p
                LEFT JOIN kompetisi k ON k.kompetisi_id = p.kompetisi_id
                ORDER BY p.proyek_id';
        return Database::pdo()->query($sql)->fetchAll();
    }

    /** @return array<int, array<string, mixed>> */
    public static function forUser(array $user): array
    {
        if (($user['role'] ?? '') === 'ADMIN') {
            return self::all();
        }
        $id = $user['proyek_id'] ?? null;
        $row = $id !== null ? self::findById($id) : null;
        return $row ? [$row] : [];
    }

    /** Cari proyek pada kode/nama, filter kompetisi. */
    public static function search(string $q, string $kompetisiId): array
    {
        $sql = 'SELECT p.proyek_id, p.namaproyek, p.kompetisi_id, k.namakompetisi, k.tanggalkompetisi
                FROM proyek p
                LEFT JOIN kompetisi k ON k.kompetisi_id = p.kompetisi_id
                WHERE 1 = 1';
        $params = [];
        if ($q !== '') {
            $sql .= ' AND (p.proyek_id ILIKE :q OR p.namaproyek ILIKE :q)';
            $params[':q'] = '%' . $q . '%';
        }
        if ($kompetisiId !== '') {
            $sql .= ' AND p.kompetisi_id = :kid';
            $params[':kid'] = $kompetisiId;
        }
        $sql .= ' ORDER BY p.proyek_id';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(string $id): ?array
    {
        return self::findById($id);
    }

    public static function findById(string $id): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT p.proyek_id, p.namaproyek, p.kompetisi_id, k.namakompetisi, k.tanggalkompetisi
             FROM proyek p
             LEFT JOIN kompetisi k ON k.kompetisi_id = p.kompetisi_id
             WHERE p.proyek_id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $id, string $nama, string $kompetisiId): bool
    {
        $stmt = Database::pdo()->prepare('INSERT INTO proyek (proyek_id, namaproyek, kompetisi_id) VALUES (:id, :nama, :kid)');
        return $stmt->execute([':id' => $id, ':nama' => $nama, ':kid' => $kompetisiId]);
    }

    public static function update(string $id, string $nama, string $kompetisiId): bool
    {
        $stmt = Database::pdo()->prepare('UPDATE proyek SET namaproyek = :nama, kompetisi_id = :kid WHERE proyek_id = :id');
        return $stmt->execute([':nama' => $nama, ':kid' => $kompetisiId, ':id' => $id]);
    }

    public static function delete(string $id): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM proyek WHERE proyek_id = :id');
        return $stmt->execute([':id' => $id]);
    }

    private function __construct()
    {
    }
}
