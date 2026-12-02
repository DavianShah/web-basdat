<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../DivisionModel.php';

/**
 * CRUD Divisi (master data global). Hanya admin yang boleh mengubah.
 */
final class DivisionController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $rows = $this->filterByQuery(DivisionModel::all(), ['divisi_id', 'namadivisi']);
        $paginator = new Paginator($rows, $this->page());
        $data = [
            'title' => 'Divisi',
            'divisions' => $paginator->rows,
            'paginator' => $paginator,
            'q' => $this->get('q'),
        ];
        $this->render('divisions/index', $data);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('divisi_id'));
        $nama = $this->post('nama');
        if ($id === '' || $nama === '') {
            $this->flash('error', 'Kode dan nama divisi wajib diisi.');
            $this->redirect('/divisions');
        }
        if (!preg_match('/^[A-Z0-9]{3}$/', $id)) {
            $this->flash('error', 'Kode divisi harus 3 karakter alfanumerik.');
            $this->redirect('/divisions');
        }
        if (mb_strlen($nama) > 50) {
            $this->flash('error', 'Nama divisi maksimal 50 karakter.');
            $this->redirect('/divisions');
        }
        if (DivisionModel::find($id)) {
            $this->reject('error', 'Kode divisi sudah dipakai.', '/divisions');
        }
        try {
            DivisionModel::create($id, $nama);
            $this->flash('success', 'Divisi ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/divisions');
    }

    public function update(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('divisi_id'));
        $nama = $this->post('nama');
        if ($id === '' || $nama === '') {
            $this->flash('error', 'Kode dan nama divisi wajib diisi.');
            $this->redirect('/divisions');
        }
        if (mb_strlen($nama) > 50) {
            $this->flash('error', 'Nama divisi maksimal 50 karakter.');
            $this->redirect('/divisions');
        }
        if (!DivisionModel::find($id)) {
            $this->reject('error', 'Divisi tidak ditemukan.', '/divisions');
        }
        try {
            DivisionModel::update($id, $nama);
            $this->flash('success', 'Divisi diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/divisions');
    }

    public function destroy(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('divisi_id'));
        try {
            DivisionModel::delete($id);
            $this->flash('success', 'Divisi dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/divisions');
    }
}
