<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../TransactionModel.php';
require_once __DIR__ . '/../ProjectModel.php';
require_once __DIR__ . '/../SponsorModel.php';

/**
 * CRUD Transaksi Keuangan. Pemimpin dibatasi pada proyek miliknya.
 */
final class TransactionController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $projects = ProjectModel::forUser($user);
        $idProyek = Auth::isAdmin() ? null : ($user['proyek_id'] ?? null);
        $q = $this->get('q');
        $jenis = $this->get('jenis');
        $proyek = strtoupper($this->get('proyek'));
        // Pemimpin selalu terkunci pada proyeknya sendiri, abaikan filter proyek lain.
        if ($idProyek !== null) {
            $proyek = $idProyek;
        }
        $rows = TransactionModel::search($q, $jenis, $proyek, $idProyek);
        $paginator = new Paginator($rows, $this->page());
        $summary = TransactionModel::summary($idProyek);
        $data = [
            'title' => 'Transaksi',
            'transactions' => $paginator->rows,
            'paginator' => $paginator,
            'projects' => $projects,
            'sponsors' => SponsorModel::all(),
            'summary' => $summary,
            'q' => $q, 'fjenis' => $jenis, 'fproyek' => $proyek,
        ];
        $this->render('transactions/index', $data);
    }

    /** Validasi umum + cek sponsor sesuai jenis. Return true jika lolos. */
    private function validateWithSponsor(string $id, string $jenis, float $jumlah, string $tanggal, string $pid, string $sid): bool
    {
        if (!$this->validate($id, $jenis, $jumlah, $tanggal, $pid, $sid)) {
            return false;
        }
        if ($sid === '' && $jenis === 'in') {
            $this->flash('error', 'Sponsor wajib diisi untuk transaksi masuk.');
            return false;
        }
        if ($sid !== '' && $jenis === 'out') {
            $this->flash('error', 'Sponsor hanya boleh diisi untuk transaksi masuk.');
            return false;
        }
        if (!Auth::canAccessProject($pid)) {
            $this->flash('error', 'Anda tidak memiliki akses ke proyek ini.');
            return false;
        }
        return true;
    }

    public function store(): void
    {
        Auth::requireLogin();
        $id = strtoupper($this->post('transaksi_id'));
        $jenis = $this->post('jenis');
        $jumlah = (float) str_replace(',', '', $this->post('jumlah'));
        $tanggal = $this->post('tanggal');
        $pid = strtoupper($this->post('proyek_id'));
        $sid = strtoupper($this->post('sponsor_id'));

        if (!$this->validateWithSponsor($id, $jenis, $jumlah, $tanggal, $pid, $sid)) {
            $this->redirect('/transactions');
        }
        if (TransactionModel::find($id)) {
            $this->reject('error', 'Kode transaksi sudah dipakai.', '/transactions');
        }
        $sidOrNull = $sid !== '' ? $sid : null;
        try {
            TransactionModel::create($id, $jenis, $jumlah, $tanggal, $pid, $sidOrNull);
            $this->flash('success', 'Transaksi ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/transactions');
    }

    public function update(): void
    {
        Auth::requireLogin();
        $id = strtoupper($this->post('transaksi_id'));
        $jenis = $this->post('jenis');
        $jumlah = (float) str_replace(',', '', $this->post('jumlah'));
        $tanggal = $this->post('tanggal');
        $pid = strtoupper($this->post('proyek_id'));
        $sid = strtoupper($this->post('sponsor_id'));

        if (!$this->validateWithSponsor($id, $jenis, $jumlah, $tanggal, $pid, $sid)) {
            $this->redirect('/transactions');
        }
        // Pemimpin tidak boleh mengubah transaksi milik proyek lain (cek proyek asal).
        $existing = TransactionModel::find($id);
        if ($existing === null) {
            $this->reject('error', 'Transaksi tidak ditemukan.', '/transactions');
        }
        if (!Auth::canAccessProject($existing['proyek_id'])) {
            $this->reject('error', 'Transaksi tidak ditemukan atau tidak diizinkan.', '/transactions');
        }
        $sidOrNull = $sid !== '' ? $sid : null;
        try {
            TransactionModel::update($id, $jenis, $jumlah, $tanggal, $pid, $sidOrNull);
            $this->flash('success', 'Transaksi diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/transactions');
    }

    public function destroy(): void
    {
        Auth::requireLogin();
        $id = strtoupper($this->post('transaksi_id'));
        $trx = TransactionModel::find($id);
        if ($trx === null || !Auth::canAccessProject($trx['proyek_id'])) {
            $this->flash('error', 'Transaksi tidak ditemukan atau tidak diizinkan.');
            $this->redirect('/transactions');
        }
        try {
            TransactionModel::delete($id);
            $this->flash('success', 'Transaksi dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/transactions');
    }

    private function validate(string $id, string $jenis, float $jumlah, string $tanggal, string $pid, string $sid): bool
    {
        if (!preg_match('/^[A-Z0-9]{4}$/', $id)) {
            $this->flash('error', 'Kode transaksi harus 4 karakter alfanumerik.');
            return false;
        }
        if (!in_array($jenis, ['in', 'out'], true)) {
            $this->flash('error', 'Jenis transaksi harus masuk atau keluar.');
            return false;
        }
        if ($jumlah <= 0) {
            $this->flash('error', 'Jumlah harus lebih dari 0.');
            return false;
        }
        if ($tanggal === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $this->flash('error', 'Tanggal transaksi tidak valid.');
            return false;
        }
        if ($pid === '') {
            $this->flash('error', 'Proyek wajib dipilih.');
            return false;
        }
        if ($sid !== '' && !preg_match('/^[A-Z0-9]{3}$/', $sid)) {
            $this->flash('error', 'Kode sponsor tidak valid.');
            return false;
        }
        return true;
    }
}
