<?php

require_once __DIR__ . '/../Controller.php';
require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../ReportModel.php';

/**
 * Laporan ringkas klub (read-only). Pemimpin hanya melihat data proyek miliknya.
 */
final class ReportController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $scope = Auth::isAdmin() ? null : Auth::scopeProjectId();
        $periode = $this->get('periode');

        $data = [
            'title' => 'Laporan',
            'scopePid' => $scope,
            'membersPerDivision' => ReportModel::membersPerDivision(),
            'projectsPerCompetition' => ReportModel::projectsPerCompetition($scope),
            'financePerProject' => ReportModel::financePerProject($scope),
            'fundingPerSponsor' => ReportModel::fundingPerSponsor(),
            'maintenancePerFacility' => ReportModel::maintenancePerFacility(),
            'kpiRows' => ReportModel::kpiPerPeriod($scope, $periode),
            'periods' => ReportModel::periods(),
            'selectedPeriod' => ($periode !== '' ? $periode : ReportModel::latestPeriod()),
            'mentors' => ReportModel::mentorsWithMentees(),
        ];
        $this->render('reports/index', $data);
    }
}
