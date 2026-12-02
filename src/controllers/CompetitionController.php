<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../CompetitionModel.php';

/**
 * CRUD Kompetisi (master data global). Hanya admin yang boleh mengubah;
 * pemimpin proyek hanya melihat.
 */
final class CompetitionController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $rows = $this->filterByQuery(CompetitionModel::all(), ['kompetisi_id', 'namakompetisi']);
        $paginator = new Paginator($rows, $this->page());
        $data = [
            'title' => 'Kompetisi',
            'competitions' => $paginator->rows,
            'paginator' => $paginator,
            'q' => $this->get('q'),
        ];
        $this->render('competitions/index', $data);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('kompetisi_id'));
        $nama = $this->post('nama');
        $tanggal = $this->post('tanggal');
        if ($id === '' || $nama === '' || $tanggal === '') {
            $this->flash('error', 'Kode, nama, dan tanggal kompetisi wajib diisi.');
            $this->redirect('/competitions');
        }
        if (!$this->validate($id, $nama, $tanggal)) {
            $this->redirect('/competitions');
        }
        if (CompetitionModel::find($id)) {
            $this->reject('error', 'Kode kompetisi sudah dipakai.', '/competitions');
        }
        try {
            CompetitionModel::create($id, $nama, $tanggal);
            $this->flash('success', 'Kompetisi ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/competitions');
    }

    public function update(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('kompetisi_id'));
        $nama = $this->post('nama');
        $tanggal = $this->post('tanggal');
        if ($nama === '' || $tanggal === '') {
            $this->reject('error', 'Nama dan tanggal kompetisi wajib diisi.', '/competitions');
        }
        if (mb_strlen($nama) > 100) {
            $this->reject('error', 'Nama kompetisi maksimal 100 karakter.', '/competitions');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || strtotime($tanggal) === false) {
            $this->reject('error', 'Tanggal kompetisi tidak valid.', '/competitions');
        }
        if (!CompetitionModel::find($id)) {
            $this->reject('error', 'Kompetisi tidak ditemukan.', '/competitions');
        }
        try {
            CompetitionModel::update($id, $nama, $tanggal);
            $this->flash('success', 'Kompetisi diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/competitions');
    }

    private function validate(string $id, string $nama, string $tanggal): bool
    {
        if (!preg_match('/^[A-Z0-9]{3}$/', $id)) {
            $this->flash('error', 'Kode kompetisi harus 3 karakter alfanumerik.');
            return false;
        }
        if (mb_strlen($nama) > 100) {
            $this->flash('error', 'Nama kompetisi maksimal 100 karakter.');
            return false;
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) || strtotime($tanggal) === false) {
            $this->flash('error', 'Tanggal kompetisi tidak valid.');
            return false;
        }
        return true;
    }

    public function destroy(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('kompetisi_id'));
        try {
            CompetitionModel::delete($id);
            $this->flash('success', 'Kompetisi dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/competitions');
    }
}
