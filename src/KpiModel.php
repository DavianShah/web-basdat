<?php

require_once __DIR__ . '/Database.php';

/**
 * Akses data KPI member (tabel Fase 3: kpi) — nilai KPI per periode YYYY-MM.
 */
final class KpiModel
{
    /** KPI dalam cakupan proyek pemimpin. $proyekId null = admin (semua). */
    public static function allForScope(?string $proyekId): array
    {
        $sql = 'SELECT k.nim, k.periode, k.nilaikpi, m.nama
                FROM kpi k
                LEFT JOIN member m ON m.nim = k.nim';
        if ($proyekId === null) {
            return Database::pdo()->query($sql . ' ORDER BY k.periode DESC, m.nama')->fetchAll();
        }
        $stmt = Database::pdo()->prepare(
            $sql . ' WHERE k.nim IN (SELECT nim FROM penugasan WHERE proyek_id = :pid)
                     ORDER BY k.periode DESC, m.nama'
        );
        $stmt->execute([':pid' => $proyekId]);
        return $stmt->fetchAll();
    }

    /** Cari KPI pada nim/nama, filter periode. $proyekId membatasi untuk pemimpin. */
    public static function search(string $q, string $periode, ?string $proyekId = null): array
    {
        $sql = 'SELECT k.nim, k.periode, k.nilaikpi, m.nama
                FROM kpi k
                LEFT JOIN member m ON m.nim = k.nim
                WHERE 1 = 1';
        $params = [];
        if ($proyekId !== null) {
            $sql .= ' AND k.nim IN (SELECT nim FROM penugasan WHERE proyek_id = :pid)';
            $params[':pid'] = $proyekId;
        }
        if ($q !== '') {
            $sql .= ' AND (k.nim ILIKE :q OR m.nama ILIKE :q)';
            $params[':q'] = '%' . $q . '%';
        }
        if ($periode !== '') {
            $sql .= ' AND k.periode = :periode';
            $params[':periode'] = $periode;
        }
        $sql .= ' ORDER BY k.periode DESC, m.nama';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Daftar periode unik yang sudah ada di tabel kpi, terbaru dulu. */
    public static function periods(): array
    {
        return array_column(
            Database::pdo()->query('SELECT DISTINCT periode FROM kpi ORDER BY periode DESC')->fetchAll(),
            'periode'
        );
    }

    public static function find(string $nim, string $periode): ?array
    {
        $stmt = Database::pdo()->prepare('SELECT nim, periode, nilaikpi FROM kpi WHERE nim = :nim AND periode = :periode');
        $stmt->execute([':nim' => $nim, ':periode' => $periode]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function create(string $nim, string $periode, string $nilai): bool
    {
        $stmt = Database::pdo()->prepare('INSERT INTO kpi (nim, periode, nilaikpi) VALUES (:nim, :periode, :nilai)');
        return $stmt->execute([':nim' => $nim, ':periode' => $periode, ':nilai' => $nilai]);
    }

    public static function update(string $nim, string $periode, string $nilai): bool
    {
        $stmt = Database::pdo()->prepare('UPDATE kpi SET nilaikpi = :nilai WHERE nim = :nim AND periode = :periode');
        return $stmt->execute([':nilai' => $nilai, ':nim' => $nim, ':periode' => $periode]);
    }

    public static function delete(string $nim, string $periode): bool
    {
        $stmt = Database::pdo()->prepare('DELETE FROM kpi WHERE nim = :nim AND periode = :periode');
        return $stmt->execute([':nim' => $nim, ':periode' => $periode]);
    }

    private function __construct()
    {
    }
}
