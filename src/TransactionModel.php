<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data transaksi keuangan proyek (tabel Fase 3: transaksi_keuangan).
 */
final class TransactionModel
{
    public static function all(?string $proyekId = null): array
    {
        if ($proyekId !== null) {
            $stmt = Database::pdo()->prepare(self::baseSql() . ' WHERE t.proyek_id = :pid ORDER BY t.tanggal DESC, t.transaksi_id');
            $stmt->execute([':pid' => $proyekId]);
            return $stmt->fetchAll();
        }
        return Database::pdo()->query(self::baseSql() . ' ORDER BY t.tanggal DESC, t.transaksi_id')->fetchAll();
    }

    /**
     * Pencarian + filter transaksi. $q mencari pada kode atau nama proyek.
     * $jenis: 'in' / 'out' / ''. $proyekId: kode proyek / ''.
     */
    public static function search(string $q, string $jenis, string $proyekId, ?string $scopePid = null): array
    {
        $sql = self::baseSql() . ' WHERE 1 = 1';
        $params = [];
        if ($scopePid !== null) {
            $sql .= ' AND t.proyek_id = :scope';
            $params[':scope'] = $scopePid;
        }
        if ($q !== '') {
            $sql .= ' AND (t.transaksi_id ILIKE :q OR p.namaproyek ILIKE :q)';
            $params[':q'] = '%' . $q . '%';
        }
        if ($jenis === 'in' || $jenis === 'out') {
            $sql .= ' AND t.jenis = :jenis';
            $params[':jenis'] = $jenis;
        }
        if ($proyekId !== '') {
            $sql .= ' AND t.proyek_id = :pid';
            $params[':pid'] = $proyekId;
        }
        $sql .= ' ORDER BY t.tanggal DESC, t.transaksi_id';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(string $id): ?array
    {
        $stmt = Database::pdo()->prepare(self::baseSql() . ' WHERE t.transaksi_id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $id, string $jenis, float $jumlah, string $tanggal, string $proyekId, ?string $sponsorId): bool
    {
        $stmt = Database::pdo()->prepare(
            'INSERT INTO transaksi_keuangan (transaksi_id, jenis, jumlah, tanggal, proyek_id, sponsor_id)
             VALUES (:id, :jenis, :jumlah, :tanggal, :pid, :sid)'
        );
        return $stmt->execute([':id' => $id, ':jenis' => $jenis, ':jumlah' => $jumlah, ':tanggal' => $tanggal, ':pid' => $proyekId, ':sid' => $sponsorId]);
    }

    public static function update(string $id, string $jenis, float $jumlah, string $tanggal, string $proyekId, ?string $sponsorId): bool
    {
        $stmt = Database::pdo()->prepare(
            'UPDATE transaksi_keuangan
             SET jenis = :jenis, jumlah = :jumlah, tanggal = :tanggal, proyek_id = :pid, sponsor_id = :sid
             WHERE transaksi_id = :id'
        );
        return $stmt->execute([':jenis' => $jenis, ':jumlah' => $jumlah, ':tanggal' => $tanggal, ':pid' => $proyekId, ':sid' => $sponsorId, ':id' => $id]);
    }

    public static function delete(string $id): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM transaksi_keuangan WHERE transaksi_id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public static function summary(?string $proyekId = null): array
    {
        $base = "SELECT COALESCE(SUM(CASE WHEN jenis = 'in' THEN jumlah ELSE 0 END), 0) AS masuk,
                        COALESCE(SUM(CASE WHEN jenis = 'out' THEN jumlah ELSE 0 END), 0) AS keluar
                 FROM transaksi_keuangan";
        if ($proyekId !== null) {
            $stmt = Database::pdo()->prepare($base . ' WHERE proyek_id = :pid');
            $stmt->execute([':pid' => $proyekId]);
        } else {
            $stmt = Database::pdo()->query($base);
        }
        $row = $stmt->fetch() ?: ['masuk' => 0, 'keluar' => 0];
        $masuk = (float) $row['masuk'];
        $keluar = (float) $row['keluar'];
        return ['masuk' => $masuk, 'keluar' => $keluar, 'saldo' => $masuk - $keluar];
    }

    private static function baseSql(): string
    {
        return 'SELECT t.transaksi_id, t.jenis, t.jumlah, t.tanggal, t.proyek_id, t.sponsor_id,
                       p.namaproyek, s.namasponsor
                FROM transaksi_keuangan t
                LEFT JOIN proyek p ON p.proyek_id = t.proyek_id
                LEFT JOIN sponsor s ON s.sponsor_id = t.sponsor_id';
    }

    private function __construct()
    {
    }
}
