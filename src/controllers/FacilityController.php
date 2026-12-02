<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../FacilityModel.php';

/**
 * CRUD Fasilitas (master data inventaris). Hanya admin yang boleh mengubah.
 */
final class FacilityController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $rows = $this->filterByQuery(FacilityModel::all(), ['fasilitas_id', 'namafasilitas']);
        $paginator = new Paginator($rows, $this->page());
        $data = [
            'title' => 'Fasilitas',
            'facilities' => $paginator->rows,
            'paginator' => $paginator,
            'q' => $this->get('q'),
        ];
        $this->render('facilities/index', $data);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('fasilitas_id'));
        $nama = $this->post('nama');
        if ($id === '' || $nama === '') {
            $this->flash('error', 'Kode dan nama fasilitas wajib diisi.');
            $this->redirect('/facilities');
        }
        if (!preg_match('/^[A-Z0-9]{3}$/', $id)) {
            $this->flash('error', 'Kode fasilitas harus 3 karakter alfanumerik.');
            $this->redirect('/facilities');
        }
        if (mb_strlen($nama) > 100) {
            $this->flash('error', 'Nama fasilitas maksimal 100 karakter.');
            $this->redirect('/facilities');
        }
        if (FacilityModel::find($id)) {
            $this->reject('error', 'Kode fasilitas sudah dipakai.', '/facilities');
        }
        try {
            FacilityModel::create($id, $nama);
            $this->flash('success', 'Fasilitas ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/facilities');
    }

    public function update(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('fasilitas_id'));
        $nama = $this->post('nama');
        if ($nama === '') {
            $this->reject('error', 'Nama fasilitas wajib diisi.', '/facilities');
        }
        if (mb_strlen($nama) > 100) {
            $this->reject('error', 'Nama fasilitas maksimal 100 karakter.', '/facilities');
        }
        if (!FacilityModel::find($id)) {
            $this->reject('error', 'Fasilitas tidak ditemukan.', '/facilities');
        }
        try {
            FacilityModel::update($id, $nama);
            $this->flash('success', 'Fasilitas diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/facilities');
    }

    public function destroy(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('fasilitas_id'));
        try {
            FacilityModel::delete($id);
            $this->flash('success', 'Fasilitas dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/facilities');
    }
}
