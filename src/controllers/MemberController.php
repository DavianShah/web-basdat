<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../MemberModel.php';
require_once __DIR__ . '/../DivisionModel.php';

/**
 * CRUD Member. Admin mengelola semua anggota; pemimpin hanya melihat.
 */
final class MemberController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $isAdmin = Auth::isAdmin();
        $scope = $isAdmin ? null : Auth::scopeProjectId();
        $q = $this->get('q');
        $divisi = strtoupper($this->get('divisi'));
        $peran = $this->get('peran');
        $members = $isAdmin ? MemberModel::search($q, $divisi, $peran) : MemberModel::allForScope($scope);
        $paginator = new Paginator($members, $this->page());
        $data = [
            'title' => 'Member',
            'members' => $paginator->rows,
            'paginator' => $paginator,
            'divisions' => DivisionModel::all(),
            'mentors' => MemberModel::allForScope($scope),
            'isAdmin' => $isAdmin,
            'q' => $q, 'fdivisi' => $divisi, 'fperan' => $peran,
        ];
        $this->render('members/index', $data);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $nim = strtoupper($this->post('nim'));
        $nama = $this->post('nama');
        $tanggal = $this->post('tanggal') ?: date('Y-m-d');
        $nohp = $this->post('nohp');
        $divisiId = strtoupper($this->post('divisi_id'));
        $mentor = strtoupper($this->post('nim_mentor'));
        if ($nim === '' || $nama === '' || $divisiId === '') {
            $this->reject('error', 'NIM, nama, dan divisi wajib diisi.', '/members');
        }
        if (!preg_match('/^[A-Z0-9]{11}$/', $nim)) {
            $this->reject('error', 'NIM harus 11 karakter alfanumerik.', '/members');
        }
        if ($mentor !== '' && $mentor === $nim) {
            $this->reject('error', 'Mentor tidak boleh sama dengan member.', '/members');
        }
        if (MemberModel::find($nim)) {
            $this->reject('error', 'NIM sudah dipakai.', '/members');
        }
        try {
            MemberModel::create($nim, $nama, $tanggal, $nohp, $divisiId, $mentor);
            $this->flash('success', 'Member ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/members');
    }

    public function update(): void
    {
        Auth::requireAdmin();
        $nim = strtoupper($this->post('nim'));
        $nama = $this->post('nama');
        $tanggal = $this->post('tanggal') ?: date('Y-m-d');
        $nohp = $this->post('nohp');
        $divisiId = strtoupper($this->post('divisi_id'));
        $mentor = strtoupper($this->post('nim_mentor'));
        if ($nama === '' || $divisiId === '') {
            $this->reject('error', 'Nama dan divisi wajib diisi.', '/members');
        }
        if ($mentor !== '' && $mentor === $nim) {
            $this->reject('error', 'Mentor tidak boleh sama dengan member.', '/members');
        }
        if (!MemberModel::find($nim)) {
            $this->reject('error', 'Member tidak ditemukan.', '/members');
        }
        try {
            MemberModel::update($nim, $nama, $tanggal, $nohp, $divisiId, $mentor);
            $this->flash('success', 'Member diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/members');
    }

    public function destroy(): void
    {
        Auth::requireAdmin();
        $nim = strtoupper($this->post('nim'));
        try {
            MemberModel::delete($nim);
            $this->flash('success', 'Member dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/members');
    }
}
