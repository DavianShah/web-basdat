<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../KpiModel.php';
require_once __DIR__ . '/../MemberModel.php';

/**
 * CRUD KPI member. Admin mengelola; pemimpin hanya melihat.
 */
final class KpiController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $isAdmin = Auth::isAdmin();
        $scope = $isAdmin ? null : Auth::scopeProjectId();
        $q = $this->get('q');
        $periode = $this->get('periode');
        $rows = KpiModel::search($q, $periode, $scope);
        $paginator = new Paginator($rows, $this->page());
        $periods = KpiModel::periods();
        $data = [
            'title' => 'KPI',
            'kpis' => $paginator->rows,
            'paginator' => $paginator,
            'members' => MemberModel::allForScope($scope),
            'periods' => $periods,
            'isAdmin' => $isAdmin,
            'q' => $q, 'fperiode' => $periode,
        ];
        $this->render('kpi/index', $data);
    }

    public function store(): void
    {
        Auth::requireAdmin();
        $nim = strtoupper($this->post('nim'));
        $periode = $this->post('periode');
        $nilai = $this->post('nilaikpi');
        if ($nim === '' || $periode === '' || $nilai === '') {
            $this->reject('error', 'Member, periode, dan nilai KPI wajib diisi.', '/kpi');
        }
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) {
            $this->reject('error', 'Periode harus berformat YYYY-MM.', '/kpi');
        }
        if (!is_numeric($nilai) || (float) $nilai < 0 || (float) $nilai > 100) {
            $this->reject('error', 'Nilai KPI harus antara 0 dan 100.', '/kpi');
        }
        if (KpiModel::find($nim, $periode)) {
            $this->reject('error', 'KPI member untuk periode ini sudah ada.', '/kpi');
        }
        try {
            KpiModel::create($nim, $periode, $nilai);
            $this->flash('success', 'KPI ditambahkan.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/kpi');
    }

    public function update(): void
    {
        Auth::requireAdmin();
        $nim = strtoupper($this->post('nim'));
        $periode = $this->post('periode');
        $nilai = $this->post('nilaikpi');
        if ($periode === '' || $nilai === '') {
            $this->reject('error', 'Periode dan nilai KPI wajib diisi.', '/kpi');
        }
        if (!is_numeric($nilai) || (float) $nilai < 0 || (float) $nilai > 100) {
            $this->reject('error', 'Nilai KPI harus antara 0 dan 100.', '/kpi');
        }
        if (!KpiModel::find($nim, $periode)) {
            $this->reject('error', 'Data KPI tidak ditemukan.', '/kpi');
        }
        try {
            KpiModel::update($nim, $periode, $nilai);
            $this->flash('success', 'KPI diperbarui.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/kpi');
    }

    public function destroy(): void
    {
        Auth::requireAdmin();
        $nim = strtoupper($this->post('nim'));
        $periode = $this->post('periode');
        try {
            KpiModel::delete($nim, $periode);
            $this->flash('success', 'KPI dihapus.');
        } catch (Throwable $e) {
            $this->flash('error', $this->dbMessage($e));
        }
        $this->redirect('/kpi');
    }
}
