<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../ProjectModel.php';
require_once __DIR__ . '/../CompetitionModel.php';

/**
 * CRUD Proyek. Admin mengelola semua; pemimpin hanya proyek miliknya.
 */
final class ProjectController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $q = $this->get('q');
        $kompetisi = strtoupper($this->get('kompetisi'));
        if (Auth::isAdmin()) {
            $rows = ProjectModel::search($q, $kompetisi);
        } else {
            $rows = ProjectModel::forUser(Auth::user());
        }
        $paginator = new Paginator($rows, $this->page());
        $data = [
            'title' => 'Proyek',
            'projects' => $paginator->rows,
            'paginator' => $paginator,
            'competitions' => CompetitionModel::all(),
            'q' => $q, 'fkompetisi' => $kompetisi,
        ];
        $this->render('projects/index', $data);
    }

    public function store(): void
    {
        Auth::requireLogin();
        $id = strtoupper($this->post('proyek_id'));
        $nama = $this->post('nama');
        $kid = strtoupper($this->post('kompetisi_id'));
        if ($id === '' || $nama === '' || $kid === '') {
            $this->flash('error', 'Kode, nama proyek, dan kompetisi wajib diisi.');
            $this->redirect('/projects');
        }
        if (!$this->validate($id, $nama)) {
            $this->redirect('/projects');
        }
        if (!Auth::canAccessProject($id)) {
            $this->reject('error', 'Anda tidak memiliki akses ke proyek ini.', '/projects');
        }
        if (ProjectModel::find($id)) {
            $this->reject('error', 'Kode proyek sudah dipakai.', '/projects');
        }
        try {
            ProjectModel::create($id, $nama, $kid);
            $this->flash('success', 'Proyek ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/projects');
    }

    public function update(): void
    {
        Auth::requireLogin();
        $id = strtoupper($this->post('proyek_id'));
        $nama = $this->post('nama');
        $kid = strtoupper($this->post('kompetisi_id'));
        if ($nama === '' || $kid === '') {
            $this->reject('error', 'Nama proyek dan kompetisi wajib diisi.', '/projects');
        }
        if (mb_strlen($nama) > 100) {
            $this->reject('error', 'Nama proyek maksimal 100 karakter.', '/projects');
        }
        if (!Auth::canAccessProject($id)) {
            $this->reject('error', 'Anda tidak memiliki akses ke proyek ini.', '/projects');
        }
        if (!ProjectModel::find($id)) {
            $this->reject('error', 'Proyek tidak ditemukan.', '/projects');
        }
        try {
            ProjectModel::update($id, $nama, $kid);
            $this->flash('success', 'Proyek diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/projects');
    }

    private function validate(string $id, string $nama): bool
    {
        if (!preg_match('/^[A-Z0-9]{3}$/', $id)) {
            $this->flash('error', 'Kode proyek harus 3 karakter alfanumerik.');
            return false;
        }
        if (mb_strlen($nama) > 100) {
            $this->flash('error', 'Nama proyek maksimal 100 karakter.');
            return false;
        }
        return true;
    }

    public function destroy(): void
    {
        Auth::requireLogin();
        $id = strtoupper($this->post('proyek_id'));
        if (!Auth::canAccessProject($id)) {
            $this->flash('error', 'Anda tidak memiliki akses ke proyek ini.');
            $this->redirect('/projects');
        }
        try {
            ProjectModel::delete($id);
            $this->flash('success', 'Proyek dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/projects');
    }
}
