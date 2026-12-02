<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data maintenance (tabel Fase 3: maintenance) — riwayat perawatan fasilitas.
 */
final class MaintenanceModel
{
    public static function all(): array
    {
        $sql = 'SELECT mt.fasilitas_id, mt.tanggalmaintenance, mt.keterangan, f.namafasilitas
                FROM maintenance mt
                LEFT JOIN fasilitas f ON f.fasilitas_id = mt.fasilitas_id
                ORDER BY mt.tanggalmaintenance DESC';
        return Database::pdo()->query($sql)->fetchAll();
    }

    public static function find(string $fasilitasId, string $tanggal): ?array
    {
        $stmt = Database::pdo()->prepare(
            'SELECT fasilitas_id, tanggalmaintenance, keterangan FROM maintenance
             WHERE fasilitas_id = :fid AND tanggalmaintenance = :tanggal'
        );
        $stmt->execute([':fid' => $fasilitasId, ':tanggal' => $tanggal]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $fasilitasId, string $tanggal, string $keterangan): bool
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO maintenance (fasilitas_id, tanggalmaintenance, keterangan) VALUES (:fid, :tanggal, :ket)'
        );
        return $stmt->execute([':fid' => $fasilitasId, ':tanggal' => $tanggal, ':ket' => $keterangan]);
    }

    public static function update(string $fasilitasId, string $tanggal, string $keterangan): bool
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE maintenance SET keterangan = :ket WHERE fasilitas_id = :fid AND tanggalmaintenance = :tanggal'
        );
        return $stmt->execute([':ket' => $keterangan, ':fid' => $fasilitasId, ':tanggal' => $tanggal]);
    }

    public static function delete(string $fasilitasId, string $tanggal): bool
    {
        $stmt = Database::pdo()->prepare(
            'DELETE FROM maintenance WHERE fasilitas_id = :fid AND tanggalmaintenance = :tanggal'
        );
        return $stmt->execute([':fid' => $fasilitasId, ':tanggal' => $tanggal]);
    }

    private function __construct()
    {
    }
}
