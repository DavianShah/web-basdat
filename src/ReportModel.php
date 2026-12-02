<?php

require_once __DIR__ . '/Database.php';

/**
 * Kueri read-only untuk halaman Laporan.
 * $scopePid = null berarti admin (semua proyek); string = batasi ke satu proyek (pemimpin).
 */
final class ReportModel
{
    /** a. Member per divisi beserta jumlah per peran engineer. */
    public static function membersPerDivision(): array
    {
        $sql = "SELECT d.divisi_id, d.namadivisi,
                       count(m.nim) AS total,
                       count(sw.nim) AS software,
                       count(ee.nim) AS electrical,
                       count(me.nim) AS mechanical
                FROM divisi d
                LEFT JOIN member m ON m.divisi_id = d.divisi_id
                LEFT JOIN software_engineer sw ON sw.nim = m.nim
                LEFT JOIN electrical_engineer ee ON ee.nim = m.nim
                LEFT JOIN mechanical_engineer me ON me.nim = m.nim
                GROUP BY d.divisi_id, d.namadivisi
                ORDER BY d.divisi_id";
        return Database::pdo()->query($sql)->fetchAll();
    }

    /** b. Proyek per kompetisi beserta jumlah anggota tim. */
    public static function projectsPerCompetition(?string $scopePid): array
    {
        $sql = 'SELECT k.kompetisi_id, k.namakompetisi, k.tanggalkompetisi,
                       p.proyek_id, p.namaproyek,
                       (SELECT count(*) FROM penugasan pen WHERE pen.proyek_id = p.proyek_id) AS team_size
                FROM kompetisi k
                LEFT JOIN proyek p ON p.kompetisi_id = k.kompetisi_id';
        $params = [];
        if ($scopePid !== null) {
            $sql .= ' WHERE p.proyek_id = :pid';
            $params[':pid'] = $scopePid;
        }
        $sql .= ' ORDER BY k.tanggalkompetisi, p.proyek_id';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** c. Pemasukan, pengeluaran, dan saldo per proyek. */
    public static function financePerProject(?string $scopePid): array
    {
        $sql = "SELECT p.proyek_id, p.namaproyek,
                       COALESCE(SUM(CASE WHEN t.jenis = 'in' THEN t.jumlah ELSE 0 END), 0) AS masuk,
                       COALESCE(SUM(CASE WHEN t.jenis = 'out' THEN t.jumlah ELSE 0 END), 0) AS keluar,
                       COALESCE(SUM(CASE WHEN t.jenis = 'in' THEN t.jumlah ELSE -t.jumlah END), 0) AS saldo
                FROM proyek p
                LEFT JOIN transaksi_keuangan t ON t.proyek_id = p.proyek_id";
        $params = [];
        if ($scopePid !== null) {
            $sql .= ' WHERE p.proyek_id = :pid';
            $params[':pid'] = $scopePid;
        }
        $sql .= ' GROUP BY p.proyek_id, p.namaproyek ORDER BY p.proyek_id';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** d. Total pendanaan per sponsor (hanya transaksi masuk). */
    public static function fundingPerSponsor(): array
    {
        $sql = "SELECT s.sponsor_id, s.namasponsor,
                       COALESCE(SUM(CASE WHEN t.jenis = 'in' THEN t.jumlah ELSE 0 END), 0) AS total
                FROM sponsor s
                LEFT JOIN transaksi_keuangan t ON t.sponsor_id = s.sponsor_id
                GROUP BY s.sponsor_id, s.namasponsor
                ORDER BY total DESC, s.sponsor_id";
        return Database::pdo()->query($sql)->fetchAll();
    }

    /** e. Riwayat maintenance per fasilitas dengan jumlah alat (satu baris per fasilitas). */
    public static function maintenancePerFacility(): array
    {
        $sql = 'SELECT f.fasilitas_id, f.namafasilitas,
                       (SELECT count(*) FROM maintenance mt WHERE mt.fasilitas_id = f.fasilitas_id) AS jumlah_maintenance,
                       (SELECT count(*) FROM alat a WHERE a.fasilitas_id = f.fasilitas_id) AS jumlah_alat
                FROM fasilitas f
                ORDER BY f.fasilitas_id';
        return Database::pdo()->query($sql)->fetchAll();
    }

    /** f. KPI per periode. $periode null = periode terbaru. */
    public static function kpiPerPeriod(?string $scopePid, ?string $periode): array
    {
        if ($periode === null || $periode === '') {
            $periode = self::latestPeriod();
        }
        $sql = 'SELECT k.nim, m.nama, k.periode, k.nilaikpi
                FROM kpi k
                LEFT JOIN member m ON m.nim = k.nim
                WHERE k.periode = :periode';
        $params = [':periode' => $periode];
        if ($scopePid !== null) {
            $sql .= ' AND k.nim IN (SELECT nim FROM penugasan WHERE proyek_id = :pid)';
            $params[':pid'] = $scopePid;
        }
        $sql .= ' ORDER BY k.nilaikpi DESC, m.nama';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Daftar periode KPI yang tersedia, terbaru dulu. */
    public static function periods(): array
    {
        return array_column(
            Database::pdo()->query('SELECT DISTINCT periode FROM kpi ORDER BY periode DESC')->fetchAll(),
            'periode'
        );
    }

    /** Periode KPI terbaru. */
    public static function latestPeriod(): ?string
    {
        $row = Database::pdo()->query('SELECT periode FROM kpi ORDER BY periode DESC LIMIT 1')->fetchColumn();
        return $row === false ? null : (string) $row;
    }

    /** g. Mentor beserta nama mentee-nya. */
    public static function mentorsWithMentees(): array
    {
        $sql = 'SELECT mm.nim AS mentor_nim, mm.nama AS mentor_nama,
                       m.nim AS mentee_nim, m.nama AS mentee_nama
                FROM member m
                JOIN member mm ON mm.nim = m.nim_mentor
                ORDER BY mm.nama, m.nama';
        return Database::pdo()->query($sql)->fetchAll();
    }

    private function __construct()
    {
    }
}
