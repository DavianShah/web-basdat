<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../MaintenanceModel.php';
require_once __DIR__ . '/../FacilityModel.php';

/**
 * CRUD Maintenance (riwayat perawatan fasilitas). Hanya admin yang boleh mengubah.
 */
final class MaintenanceController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $rows = $this->filterByQuery(MaintenanceModel::all(), ['fasilitas_id', 'namafasilitas', 'keterangan', 'tanggalmaintenance']);
        $paginator = new Paginator($rows, $this->page());
        $data = [
            'title' => 'Maintenance',
            'records' => $paginator->rows,
            'paginator' => $paginator,
            'facilities' => FacilityModel::all(),
            'isAdmin' => Auth::isAdmin(),
            'q' => $this->get('q'),
        ];
        $this->render('maintenance/index', $data);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $fasilitasId = strtoupper($this->post('fasilitas_id'));
        $tanggal = $this->post('tanggal');
        $keterangan = $this->post('keterangan');
        if ($fasilitasId === '' || $tanggal === '' || $keterangan === '') {
            $this->flash('error', 'Fasilitas, tanggal, dan keterangan wajib diisi.');
            $this->redirect('/maintenance');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || strtotime($tanggal) === false) {
            $this->flash('error', 'Tanggal maintenance tidak valid.');
            $this->redirect('/maintenance');
        }
        if (mb_strlen($keterangan) > 255) {
            $this->flash('error', 'Keterangan maksimal 255 karakter.');
            $this->redirect('/maintenance');
        }
        if (MaintenanceModel::find($fasilitasId, $tanggal)) {
            $this->reject('error', 'Riwayat maintenance untuk fasilitas dan tanggal ini sudah ada.', '/maintenance');
        }
        try {
            MaintenanceModel::create($fasilitasId, $tanggal, $keterangan);
            $this->flash('success', 'Maintenance ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/maintenance');
    }

    public function update(): void
    {
        Auth::requireAdmin();
        $fasilitasId = strtoupper($this->post('fasilitas_id'));
        $tanggal = $this->post('tanggal');
        $keterangan = $this->post('keterangan');
        if ($keterangan === '') {
            $this->reject('error', 'Keterangan wajib diisi.', '/maintenance');
        }
        if (mb_strlen($keterangan) > 255) {
            $this->reject('error', 'Keterangan maksimal 255 karakter.', '/maintenance');
        }
        if (!MaintenanceModel::find($fasilitasId, $tanggal)) {
            $this->reject('error', 'Riwayat maintenance tidak ditemukan.', '/maintenance');
        }
        try {
            MaintenanceModel::update($fasilitasId, $tanggal, $keterangan);
            $this->flash('success', 'Maintenance diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/maintenance');
    }

    public function destroy(): void
    {
        Auth::requireAdmin();
        $fasilitasId = strtoupper($this->post('fasilitas_id'));
        $tanggal = $this->post('tanggal');
        try {
            MaintenanceModel::delete($fasilitasId, $tanggal);
            $this->flash('success', 'Maintenance dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/maintenance');
    }
}
