<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../ProjectModel.php';
require_once __DIR__ . '/../TransactionModel.php';

/**
 * Dashboard: ringkasan proyek, keuangan, anggota, dan transaksi terbaru.
 * Pemimpin hanya melihat proyek miliknya; admin melihat semuanya.
 */
final class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $projects = ProjectModel::forUser($user);
        $scope = Auth::isAdmin() ? null : ($user['proyek_id'] ?? null);
        $data = [
            'title' => 'Dashboard',
            'projects' => $projects,
            'summary' => TransactionModel::summary($scope),
            'memberCount' => $this->memberCount($scope),
            'activeProjects' => count($projects),
            'membersPerDivision' => $this->membersPerDivision($scope),
            'latestTransactions' => $this->latestTransactions($scope),
        ];
        $this->render('dashboard', $data);
    }

    /** Jumlah anggota: admin = semua anggota; pemimpin = anggota pada proyeknya. */
    private function memberCount(?string $scope): int
    {
        if ($scope === null) {
            return (int) Database::pdo()->query('SELECT count(*) FROM member')->fetchColumn();
        }
        $stmt = Database::pdo()->prepare(
            'SELECT count(DISTINCT nim) FROM penugasan WHERE proyek_id = :pid'
        );
        $stmt->execute([':pid' => $scope]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Anggota per divisi (untuk grafik batang). Pemimpin hanya menghitung
     * anggota yang punya penugasan pada proyeknya.
     * @return array<int, array{divisi_id:string, namadivisi:string, jumlah:int}>
     */
    private function membersPerDivision(?string $scope): array
    {
        $sql = 'SELECT d.divisi_id, d.namadivisi, count(m.nim) AS jumlah
                FROM divisi d
                LEFT JOIN member m ON m.divisi_id = d.divisi_id';
        $params = [];
        if ($scope !== null) {
            $sql .= ' AND (m.nim IS NULL OR m.nim IN (SELECT nim FROM penugasan WHERE proyek_id = :pid))';
            $params[':pid'] = $scope;
        }
        $sql .= ' GROUP BY d.divisi_id, d.namadivisi ORDER BY d.divisi_id';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return array_map(function ($r) {
            $r['jumlah'] = (int) $r['jumlah'];
            return $r;
        }, $stmt->fetchAll());
    }

    /**
     * Lima transaksi terbaru dalam cakupan.
     * @return array<int, array<string, mixed>>
     */
    private function latestTransactions(?string $scope): array
    {
        $sql = 'SELECT t.transaksi_id, t.jenis, t.jumlah, t.tanggal, t.proyek_id, p.namaproyek
                FROM transaksi_keuangan t
                LEFT JOIN proyek p ON p.proyek_id = t.proyek_id';
        $params = [];
        if ($scope !== null) {
            $sql .= ' WHERE t.proyek_id = :pid';
            $params[':pid'] = $scope;
        }
        $sql .= ' ORDER BY t.tanggal DESC, t.transaksi_id DESC LIMIT 5';
        $stmt = Database::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
