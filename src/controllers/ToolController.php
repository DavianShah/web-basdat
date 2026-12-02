<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../ToolModel.php';
require_once __DIR__ . '/../FacilityModel.php';

/**
 * CRUD Alat (peralatan dalam fasilitas). Hanya admin yang boleh mengubah.
 */
final class ToolController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $rows = $this->filterByQuery(ToolModel::all(), ['alat_id', 'namaalat', 'namafasilitas']);
        $paginator = new Paginator($rows, $this->page());
        $data = [
            'title' => 'Alat',
            'tools' => $paginator->rows,
            'paginator' => $paginator,
            'facilities' => FacilityModel::all(),
            'isAdmin' => Auth::isAdmin(),
            'q' => $this->get('q'),
        ];
        $this->render('tools/index', $data);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('alat_id'));
        $nama = $this->post('nama');
        $fasilitasId = strtoupper($this->post('fasilitas_id'));
        if ($id === '' || $nama === '' || $fasilitasId === '') {
            $this->flash('error', 'Kode, nama alat, dan fasilitas wajib diisi.');
            $this->redirect('/tools');
        }
        if (!preg_match('/^[A-Z0-9]{4}$/', $id)) {
            $this->flash('error', 'Kode alat harus 4 karakter alfanumerik.');
            $this->redirect('/tools');
        }
        if (mb_strlen($nama) > 100) {
            $this->flash('error', 'Nama alat maksimal 100 karakter.');
            $this->redirect('/tools');
        }
        if (ToolModel::find($id)) {
            $this->reject('error', 'Kode alat sudah dipakai.', '/tools');
        }
        try {
            ToolModel::create($id, $nama, $fasilitasId);
            $this->flash('success', 'Alat ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/tools');
    }

    public function update(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('alat_id'));
        $nama = $this->post('nama');
        $fasilitasId = strtoupper($this->post('fasilitas_id'));
        if ($nama === '' || $fasilitasId === '') {
            $this->reject('error', 'Nama alat dan fasilitas wajib diisi.', '/tools');
        }
        if (mb_strlen($nama) > 100) {
            $this->reject('error', 'Nama alat maksimal 100 karakter.', '/tools');
        }
        if (!ToolModel::find($id)) {
            $this->reject('error', 'Alat tidak ditemukan.', '/tools');
        }
        try {
            ToolModel::update($id, $nama, $fasilitasId);
            $this->flash('success', 'Alat diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/tools');
    }

    public function destroy(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('alat_id'));
        try {
            ToolModel::delete($id);
            $this->flash('success', 'Alat dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/tools');
    }
}
