<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../SponsorModel.php';

/**
 * CRUD Sponsor (master data global). Hanya admin yang boleh mengubah;
 * pemimpin proyek hanya melihat.
 */
final class SponsorController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $rows = $this->filterByQuery(SponsorModel::all(), ['sponsor_id', 'namasponsor']);
        $paginator = new Paginator($rows, $this->page());
        $data = [
            'title' => 'Sponsor',
            'sponsors' => $paginator->rows,
            'paginator' => $paginator,
            'q' => $this->get('q'),
        ];
        $this->render('sponsors/index', $data);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('sponsor_id'));
        $nama = $this->post('nama');
        if ($id === '' || $nama === '') {
            $this->flash('error', 'Kode dan nama sponsor wajib diisi.');
            $this->redirect('/sponsors');
        }
        if (!$this->validate($id, $nama)) {
            $this->redirect('/sponsors');
        }
        if (SponsorModel::find($id)) {
            $this->reject('error', 'Kode sponsor sudah dipakai.', '/sponsors');
        }
        try {
            SponsorModel::create($id, $nama);
            $this->flash('success', 'Sponsor ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/sponsors');
    }

    public function update(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('sponsor_id'));
        $nama = $this->post('nama');
        if ($nama === '') {
            $this->reject('error', 'Nama sponsor wajib diisi.', '/sponsors');
        }
        if (mb_strlen($nama) > 100) {
            $this->reject('error', 'Nama sponsor maksimal 100 karakter.', '/sponsors');
        }
        if (!SponsorModel::find($id)) {
            $this->reject('error', 'Sponsor tidak ditemukan.', '/sponsors');
        }
        try {
            SponsorModel::update($id, $nama);
            $this->flash('success', 'Sponsor diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/sponsors');
    }

    private function validate(string $id, string $nama): bool
    {
        if (!preg_match('/^[A-Z0-9]{3}$/', $id)) {
            $this->flash('error', 'Kode sponsor harus 3 karakter alfanumerik.');
            return false;
        }
        if (mb_strlen($nama) > 100) {
            $this->flash('error', 'Nama sponsor maksimal 100 karakter.');
            return false;
        }
        return true;
    }

    public function destroy(): void
    {
        Auth::requireAdmin();
        $id = strtoupper($this->post('sponsor_id'));
        try {
            SponsorModel::delete($id);
            $this->flash('success', 'Sponsor dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/sponsors');
    }
}
