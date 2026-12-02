<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../EngineerModel.php';

/**
 * CRUD Engineer (3 tabel spesialisasi). Hanya admin yang boleh mengubah.
 */
final class EngineerController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $isAdmin = Auth::isAdmin();
        $data = [
            'title' => 'Engineer',
            'grouped' => EngineerModel::allGrouped($isAdmin ? null : Auth::scopeProjectId()),
            'available' => $isAdmin ? EngineerModel::availableMembers() : [],
            'isAdmin' => $isAdmin,
        ];
        $this->render('engineers/index', $data);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $type = $this->post('type');
        $nim = strtoupper($this->post('nim'));
        $keahlian = $this->post('keahlian');
        if (!in_array($type, EngineerModel::TYPES, true)) {
            $this->reject('error', 'Jenis engineer tidak valid.', '/engineers');
        }
        if ($nim === '' || $keahlian === '') {
            $this->reject('error', 'NIM dan keahlian wajib diisi.', '/engineers');
        }
        if (!preg_match('/^[A-Z0-9]{11}$/', $nim)) {
            $this->reject('error', 'NIM harus 11 karakter alfanumerik.', '/engineers');
        }
        if (mb_strlen($keahlian) > 100) {
            $this->reject('error', 'Keahlian maksimal 100 karakter.', '/engineers');
        }
        if (EngineerModel::find($type, $nim)) {
            $this->reject('error', 'Member sudah terdaftar sebagai engineer jenis ini.', '/engineers');
        }
        try {
            EngineerModel::create($type, $nim, $keahlian);
            $this->flash('success', 'Engineer ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/engineers');
    }

    public function update(): void
    {
        Auth::requireAdmin();
        $type = $this->post('type');
        $nim = strtoupper($this->post('nim'));
        $keahlian = $this->post('keahlian');
        if (!in_array($type, EngineerModel::TYPES, true)) {
            $this->reject('error', 'Jenis engineer tidak valid.', '/engineers');
        }
        if ($keahlian === '') {
            $this->reject('error', 'Keahlian wajib diisi.', '/engineers');
        }
        if (mb_strlen($keahlian) > 100) {
            $this->reject('error', 'Keahlian maksimal 100 karakter.', '/engineers');
        }
        if (!EngineerModel::find($type, $nim)) {
            $this->reject('error', 'Data engineer tidak ditemukan.', '/engineers');
        }
        try {
            EngineerModel::update($type, $nim, $keahlian);
            $this->flash('success', 'Engineer diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/engineers');
    }

    public function destroy(): void
    {
        Auth::requireAdmin();
        $type = $this->post('type');
        $nim = strtoupper($this->post('nim'));
        if (!in_array($type, EngineerModel::TYPES, true)) {
            $this->flash('error', 'Jenis engineer tidak valid.');
            $this->redirect('/engineers');
        }
        try {
            EngineerModel::delete($type, $nim);
            $this->flash('success', 'Engineer dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/engineers');
    }
}
