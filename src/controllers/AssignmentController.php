<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../AssignmentModel.php';
require_once __DIR__ . '/../MemberModel.php';
require_once __DIR__ . '/../ProjectModel.php';

/**
 * CRUD Penugasan (member ke proyek). Pemimpin hanya melihat/mengelola proyek miliknya.
 */
final class AssignmentController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $assignments = AssignmentModel::all();
        if (!Auth::isAdmin()) {
            $own = $user['proyek_id'] ?? null;
            $assignments = array_values(array_filter(
                $assignments,
                fn ($a) => $own !== null && $a['proyek_id'] === $own
            ));
        }
        $data = [
            'title' => 'Penugasan',
            'assignments' => $assignments,
            'members' => MemberModel::all(),
            'projects' => ProjectModel::forUser($user),
            'isAdmin' => Auth::isAdmin(),
        ];
        $this->render('assignments/index', $data);
    }

    public function store(): void
    {
        Auth::requireLogin();
        $nim = strtoupper($this->post('nim'));
        $proyekId = strtoupper($this->post('proyek_id'));
        $role = $this->post('role');
        $tanggal = $this->post('tanggal') ?: date('Y-m-d');
        if ($nim === '' || $proyekId === '' || $role === '') {
            $this->flash('error', 'Member, proyek, dan role wajib diisi.');
            $this->redirect('/assignments');
        }
        if (!Auth::canAccessProject($proyekId)) {
            $this->reject('error', 'Anda tidak memiliki akses ke proyek ini.', '/assignments');
        }
        if (AssignmentModel::find($nim, $proyekId)) {
            $this->reject('error', 'Member sudah ditugaskan di proyek ini.', '/assignments');
        }
        try {
            AssignmentModel::create($nim, $proyekId, $role, $tanggal);
            $this->flash('success', 'Penugasan ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/assignments');
    }

    public function update(): void
    {
        Auth::requireLogin();
        $nim = strtoupper($this->post('nim'));
        $proyekId = strtoupper($this->post('proyek_id'));
        $role = $this->post('role');
        $tanggal = $this->post('tanggal') ?: date('Y-m-d');
        if ($role === '') {
            $this->reject('error', 'Role wajib diisi.', '/assignments');
        }
        if (!Auth::canAccessProject($proyekId)) {
            $this->reject('error', 'Anda tidak memiliki akses ke proyek ini.', '/assignments');
        }
        if (!AssignmentModel::find($nim, $proyekId)) {
            $this->reject('error', 'Penugasan tidak ditemukan.', '/assignments');
        }
        try {
            AssignmentModel::update($nim, $proyekId, $role, $tanggal);
            $this->flash('success', 'Penugasan diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/assignments');
    }

    public function destroy(): void
    {
        Auth::requireLogin();
        $nim = strtoupper($this->post('nim'));
        $proyekId = strtoupper($this->post('proyek_id'));
        if (!Auth::canAccessProject($proyekId)) {
            $this->flash('error', 'Anda tidak memiliki akses ke proyek ini.');
            $this->redirect('/assignments');
        }
        try {
            AssignmentModel::delete($nim, $proyekId);
            $this->flash('success', 'Penugasan dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/assignments');
    }
}
