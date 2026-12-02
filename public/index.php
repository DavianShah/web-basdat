<?php

/**
 * Front controller aplikasi IPB Robotic Club (PHP native + PostgreSQL Fase 3).
 * Bootstrap: autoloader sederhana, sesi, CSRF, routing berdasarkan path.
 */

require_once dirname(__DIR__) . '/src/Env.php';
require_once dirname(__DIR__) . '/src/Database.php';
require_once dirname(__DIR__) . '/src/Auth.php';
require_once dirname(__DIR__) . '/src/Csrf.php';
require_once dirname(__DIR__) . '/src/Controller.php';
require_once dirname(__DIR__) . '/src/Paginator.php';
require_once dirname(__DIR__) . '/src/DivisionModel.php';
require_once dirname(__DIR__) . '/src/MemberModel.php';
require_once dirname(__DIR__) . '/src/KpiModel.php';
require_once dirname(__DIR__) . '/src/AssignmentModel.php';
require_once dirname(__DIR__) . '/src/FacilityModel.php';
require_once dirname(__DIR__) . '/src/ToolModel.php';
require_once dirname(__DIR__) . '/src/MaintenanceModel.php';
require_once dirname(__DIR__) . '/src/EngineerModel.php';
require_once dirname(__DIR__) . '/src/ProjectModel.php';
require_once dirname(__DIR__) . '/src/TransactionModel.php';
require_once dirname(__DIR__) . '/src/CompetitionModel.php';
require_once dirname(__DIR__) . '/src/SponsorModel.php';
require_once dirname(__DIR__) . '/src/controllers/AuthController.php';
require_once dirname(__DIR__) . '/src/controllers/DashboardController.php';
require_once dirname(__DIR__) . '/src/controllers/DivisionController.php';
require_once dirname(__DIR__) . '/src/controllers/MemberController.php';
require_once dirname(__DIR__) . '/src/controllers/EngineerController.php';
require_once dirname(__DIR__) . '/src/controllers/KpiController.php';
require_once dirname(__DIR__) . '/src/controllers/AssignmentController.php';
require_once dirname(__DIR__) . '/src/controllers/ProjectController.php';
require_once dirname(__DIR__) . '/src/controllers/TransactionController.php';
require_once dirname(__DIR__) . '/src/controllers/CompetitionController.php';
require_once dirname(__DIR__) . '/src/controllers/SponsorController.php';
require_once dirname(__DIR__) . '/src/controllers/FacilityController.php';
require_once dirname(__DIR__) . '/src/controllers/ToolController.php';
require_once dirname(__DIR__) . '/src/controllers/MaintenanceController.php';
require_once dirname(__DIR__) . '/src/controllers/ReportController.php';

// Jangan tampilkan error internal; catat ke log Apache sebagai gantinya.
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Header keamanan dasar (cadangan bila .htaccess tidak dipakai).
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

/** Halaman 500 ringkas tanpa membocorkan detail internal. */
function emit_500(): void
{
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/plain; charset=utf-8');
    }
    echo "Terjadi kesalahan pada server. Silakan coba lagi nanti.";
}

// Catat error PHP (warning/notice/deprecated) ke log tanpa menampilkannya.
set_error_handler(function (int $no, string $str, string $file, int $line): bool {
    error_log(sprintf('PHP %s: %s in %s:%d', $no, $str, $file, $line));
    return true;
});

try {
    main();
} catch (Throwable $e) {
    // Jangan pernah bocorkan host, user, atau pesan internal database.
    error_log('Uncaught: ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
    emit_500();
}

function main(): void
{
    Env::load(dirname(__DIR__) . '/.env');
    Auth::start();
    Csrf::guard();

    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $method = $_SERVER['REQUEST_METHOD'];
    $auth = new AuthController();

    if ($path === '/login') {
        if ($method === 'POST') {
            $auth->login();
        } else {
            $auth->loginForm();
        }
        exit;
    }
    if ($path === '/logout' && $method === 'POST') {
        $auth->logout();
        exit;
    }

    switch ($path) {
        case '/':
        case '/dashboard':
            $controller = new DashboardController();
            $controller->index();
            break;
        case '/reports':
            $controller = new ReportController();
            $controller->index();
            break;
        case '/projects':
            $controller = new ProjectController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/projects/update':
            (new ProjectController())->update();
            break;
        case '/projects/delete':
            (new ProjectController())->destroy();
            break;
        case '/divisions':
            $controller = new DivisionController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/divisions/update':
            (new DivisionController())->update();
            break;
        case '/divisions/delete':
            (new DivisionController())->destroy();
            break;
        case '/members':
            $controller = new MemberController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/members/update':
            (new MemberController())->update();
            break;
        case '/members/delete':
            (new MemberController())->destroy();
            break;
        case '/engineers':
            $controller = new EngineerController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/engineers/update':
            (new EngineerController())->update();
            break;
        case '/engineers/delete':
            (new EngineerController())->destroy();
            break;
        case '/kpi':
            $controller = new KpiController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/kpi/update':
            (new KpiController())->update();
            break;
        case '/kpi/delete':
            (new KpiController())->destroy();
            break;
        case '/assignments':
            $controller = new AssignmentController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/assignments/update':
            (new AssignmentController())->update();
            break;
        case '/assignments/delete':
            (new AssignmentController())->destroy();
            break;
        case '/facilities':
            $controller = new FacilityController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/facilities/update':
            (new FacilityController())->update();
            break;
        case '/facilities/delete':
            (new FacilityController())->destroy();
            break;
        case '/tools':
            $controller = new ToolController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/tools/update':
            (new ToolController())->update();
            break;
        case '/tools/delete':
            (new ToolController())->destroy();
            break;
        case '/maintenance':
            $controller = new MaintenanceController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/maintenance/update':
            (new MaintenanceController())->update();
            break;
        case '/maintenance/delete':
            (new MaintenanceController())->destroy();
            break;
        case '/transactions':
            $controller = new TransactionController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/transactions/update':
            (new TransactionController())->update();
            break;
        case '/transactions/delete':
            (new TransactionController())->destroy();
            break;
        case '/competitions':
            $controller = new CompetitionController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/competitions/update':
            (new CompetitionController())->update();
            break;
        case '/competitions/delete':
            (new CompetitionController())->destroy();
            break;
        case '/sponsors':
            $controller = new SponsorController();
            $method === 'POST' ? $controller->store() : $controller->index();
            break;
        case '/sponsors/update':
            (new SponsorController())->update();
            break;
        case '/sponsors/delete':
            (new SponsorController())->destroy();
            break;
        default:
            http_response_code(404);
            echo 'Halaman tidak ditemukan.';
    }
}
