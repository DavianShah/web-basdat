<?php
/**
 * Layout utama: sidebar 240px (desktop) / rail 72px (tablet) / bottom tab bar (mobile).
 * Semua ikon inline SVG line monochrome, tanpa dependency eksternal.
 */

$navCurrent = $navCurrent ?? '';
$userRole = $user['role'] ?? '';

/** Render satu link navigasi. */
function nav_item(string $href, string $key, string $label, string $icon, bool $active): void
{
    $cls = 'nav-link' . ($active ? ' active' : '');
    $aria = $active ? ' aria-current="page"' : '';
    echo '<a href="' . htmlspecialchars($href) . '" class="' . $cls . '"' . $aria . '>';
    echo $icon;
    echo '<span class="nav-label">' . htmlspecialchars($label) . '</span>';
    echo '</a>';
}

$iconDashboard = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>';
$iconProject = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path d="M3 7.5 12 12l9-4.5M12 12v9"/></svg>';
$iconTrx = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6"/></svg>';
$iconComp = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4h8v4a4 4 0 0 1-8 0V4Z"/><path d="M8 5H5v2a3 3 0 0 0 3 3M16 5h3v2a3 3 0 0 1-3 3M12 12v4M9 20h6M10 16h4"/></svg>';
$iconSponsor = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l4-4 4 2 3-2 4 4"/><path d="M3 11v5l4 3 5-2 5 2 4-3v-5"/><path d="M11 9l-3 3 2 2 2-2"/></svg>';
$iconTabProject = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9Z"/><path d="M3 7.5 12 12l9-4.5M12 12v9"/></svg>';
$iconDivisi = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>';
$iconMember = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c0-3.5 3-6 6.5-6s6.5 2.5 6.5 6"/><path d="M17 5.5a3 3 0 0 1 0 5.5M18.5 20c0-2-.7-3.8-1.8-5.2"/></svg>';
$iconEngineer = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6.5 4.5v6a3 3 0 0 0 3 3v6M9.5 4.5v3M12.5 4.5v3M17.5 4.5v15M17.5 4.5a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2"/></svg>';
$iconKpi = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V4M4 20h16"/><path d="M7 16l4-5 3 3 5-7"/></svg>';
$iconAssign = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7"/><path d="M9 4H7a2 2 0 0 0-2 2v0M9 4v1a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1V4"/><path d="M8 13h5M8 17h4"/></svg>';
$iconFacility = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 21V6a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v15"/><path d="M15 10h4a1 1 0 0 1 1 1v10M3 21h18"/><path d="M7 9h2M7 13h2M7 17h2M11 9h1M11 13h1M11 17h1"/></svg>';
$iconTool = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 5.5a4 4 0 0 0-5.6 5L3 16.4V21h4.6l5.9-5.9a4 4 0 0 0 5-5.6l-3 3-2.5-2.5 3-3Z"/></svg>';
$iconMaint = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.5 11.5 12 20a5 5 0 0 1-7-7l8.5-8.5a3.5 3.5 0 0 1 5 5L10 18a1.5 1.5 0 0 1-2-2l7.5-7.5"/></svg>';
$iconReport = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h9l4 4v14H6z"/><path d="M15 3v4h4"/><path d="M9 17v-4M12 17v-6M15 17v-2"/></svg>';
$iconMore = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'IPB Robotic Club') ?> — IPB Robotic Club</title>
    <!-- Font: memakai stack font sistem (Inter bila tersedia lokal, lalu fallback sistem) agar tampilan tetap benar tanpa jaringan. -->
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<?php if (!empty($user)): ?>
<div class="app">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span class="brand-mark"><img src="/assets/logo.png" alt="Logo IPB Robotic Club"></span>
            <span class="brand-name">IPB Robotic Club</span>
        </div>
        <nav class="sidebar-nav" aria-label="Navigasi utama">
            <div class="nav-group">
                <span class="nav-section">Overview</span>
                <?php nav_item('/dashboard', 'dashboard', 'Dashboard', $iconDashboard, $navCurrent === 'dashboard'); ?>
                <?php nav_item('/reports', 'reports', 'Laporan', $iconReport, $navCurrent === 'reports'); ?>
            </div>
            <div class="nav-group">
                <span class="nav-section">Organisasi</span>
                <?php nav_item('/divisions', 'divisions', 'Divisi', $iconDivisi, $navCurrent === 'divisions'); ?>
                <?php nav_item('/members', 'members', 'Member', $iconMember, $navCurrent === 'members'); ?>
                <?php nav_item('/engineers', 'engineers', 'Engineer', $iconEngineer, $navCurrent === 'engineers'); ?>
                <?php nav_item('/kpi', 'kpi', 'KPI', $iconKpi, $navCurrent === 'kpi'); ?>
            </div>
            <div class="nav-group">
                <span class="nav-section">Proyek</span>
                <?php nav_item('/projects', 'projects', 'Proyek', $iconProject, $navCurrent === 'projects'); ?>
                <?php nav_item('/assignments', 'assignments', 'Penugasan', $iconAssign, $navCurrent === 'assignments'); ?>
            </div>
            <div class="nav-group">
                <span class="nav-section">Keuangan</span>
                <?php nav_item('/transactions', 'transactions', 'Transaksi', $iconTrx, $navCurrent === 'transactions'); ?>
                <?php if ($userRole === 'ADMIN'): ?>
                    <?php nav_item('/competitions', 'competitions', 'Kompetisi', $iconComp, $navCurrent === 'competitions'); ?>
                    <?php nav_item('/sponsors', 'sponsors', 'Sponsor', $iconSponsor, $navCurrent === 'sponsors'); ?>
                <?php endif; ?>
            </div>
            <div class="nav-group">
                <span class="nav-section">Inventaris</span>
                <?php nav_item('/facilities', 'facilities', 'Fasilitas', $iconFacility, $navCurrent === 'facilities'); ?>
                <?php nav_item('/tools', 'tools', 'Alat', $iconTool, $navCurrent === 'tools'); ?>
                <?php nav_item('/maintenance', 'maintenance', 'Maintenance', $iconMaint, $navCurrent === 'maintenance'); ?>
            </div>
        </nav>
    </aside>

    <div class="workspace">
        <header class="topbar">
            <span class="topbar-title"><?= htmlspecialchars($title ?? 'Dashboard') ?></span>
            <div class="topbar-right">
                <div class="userbox">
                    <span class="email"><?= htmlspecialchars($user['email']) ?></span>
                    <span class="role"><?= htmlspecialchars($user['role']) ?></span>
                    <span class="avatar" title="<?= htmlspecialchars($user['email']) ?>"><?= strtoupper(substr($user['email'], 0, 1)) ?></span>
                    <form method="post" action="/logout"><?= $csrfField ?? '' ?>
                        <button class="btn btn-ghost" type="submit">Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="container">
            <?php if (!empty($flash)): ?>
                <div class="flash flash-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['message']) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </main>

        <footer class="footer">Tugas Akhir Basis Data — IPB Robotic Club</footer>
    </div>

    <nav class="tabbar" aria-label="Navigasi mobile">
        <?php
        nav_item('/dashboard', 'dashboard', 'Dashboard', $iconDashboard, $navCurrent === 'dashboard');
        nav_item('/projects', 'projects', 'Proyek', $iconTabProject, $navCurrent === 'projects');
        nav_item('/transactions', 'transactions', 'Keuangan', $iconTrx, $navCurrent === 'transactions');
        ?>
        <button type="button" class="tabbar-more-btn" aria-label="Lainnya" aria-expanded="false">
            <?= $iconMore ?><span class="nav-label">Lainnya</span>
        </button>
    </nav>

    <div class="more-sheet" hidden>
        <div class="more-sheet-backdrop"></div>
        <div class="more-sheet-panel" role="dialog" aria-label="Semua halaman">
            <div class="more-sheet-head">
                <span>Semua halaman</span>
                <button type="button" class="btn btn-ghost more-sheet-close">Tutup</button>
            </div>
            <nav class="more-sheet-nav">
                <a href="/dashboard">Dashboard</a>
                <a href="/reports">Laporan</a>
                <a href="/divisions">Divisi</a>
                <a href="/members">Member</a>
                <a href="/engineers">Engineer</a>
                <a href="/kpi">KPI</a>
                <a href="/projects">Proyek</a>
                <a href="/assignments">Penugasan</a>
                <a href="/transactions">Transaksi</a>
                <?php if ($userRole === 'ADMIN'): ?>
                <a href="/competitions">Kompetisi</a>
                <a href="/sponsors">Sponsor</a>
                <?php endif; ?>
                <a href="/facilities">Fasilitas</a>
                <a href="/tools">Alat</a>
                <a href="/maintenance">Maintenance</a>
            </nav>
        </div>
    </div>
</div>
<script>
// Toggle baris/panel edit dan form tambah via atribut data-toggle="#selector".
document.querySelectorAll('[data-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var el = document.querySelector(btn.dataset.toggle);
        if (!el) return;
        el.hidden = !el.hidden;
        if (btn.hasAttribute('aria-expanded')) {
            btn.setAttribute('aria-expanded', el.hidden ? 'false' : 'true');
        }
    });
});

// Lembar navigasi "Lainnya" di mobile.
(function () {
    var btn = document.querySelector('.tabbar-more-btn');
    var sheet = document.querySelector('.more-sheet');
    if (!btn || !sheet) return;
    function setSheet(open) {
        sheet.hidden = !open;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    btn.addEventListener('click', function (e) {
        e.stopPropagation();
        setSheet(sheet.hidden);
    });
    sheet.querySelector('.more-sheet-backdrop').addEventListener('click', function () { setSheet(false); });
    sheet.querySelector('.more-sheet-close').addEventListener('click', function () { setSheet(false); });
    sheet.querySelectorAll('.more-sheet-nav a').forEach(function (a) {
        a.addEventListener('click', function () { setSheet(false); });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setSheet(false);
    });
})();
</script>
<?php else: ?>
    <?= $content ?>
<?php endif; ?>
</body>
</html>
