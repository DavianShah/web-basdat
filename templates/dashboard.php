<?php $navCurrent = 'dashboard'; $isAdmin = ($user['role'] ?? '') === 'ADMIN'; ?>
<div class="page-header">
    <h1>Dashboard</h1>
    <p><?= $isAdmin
        ? 'Ringkasan seluruh proyek dan keuangan klub.'
        : 'Ringkasan proyek dan keuangan milik Anda (' . htmlspecialchars($user['proyek_id'] ?? '') . ').' ?></p>
</div>

<section class="grid-3">
    <div class="card stat">
        <div class="stat-label">Total Anggota</div>
        <div class="stat-value"><?= number_format($memberCount, 0, ',', '.') ?></div>
    </div>
    <div class="card stat">
        <div class="stat-label">Proyek Aktif</div>
        <div class="stat-value"><?= number_format($activeProjects, 0, ',', '.') ?></div>
    </div>
</section>

<section class="grid-3">
    <div class="card stat">
        <div class="stat-label">Total Masuk</div>
        <div class="stat-value in">Rp <?= number_format($summary['masuk'], 0, ',', '.') ?></div>
    </div>
    <div class="card stat">
        <div class="stat-label">Total Keluar</div>
        <div class="stat-value out">Rp <?= number_format($summary['keluar'], 0, ',', '.') ?></div>
    </div>
    <div class="card stat">
        <div class="stat-label">Saldo</div>
        <div class="stat-value">Rp <?= number_format($summary['saldo'], 0, ',', '.') ?></div>
    </div>
</section>

<section class="card">
    <h2>Anggota per Divisi</h2>
    <?php
    $maxCount = 0;
    foreach ($membersPerDivision as $row) {
        if ($row['jumlah'] > $maxCount) $maxCount = $row['jumlah'];
    }
    ?>
    <?php if (empty($membersPerDivision)): ?>
        <p class="empty">Belum ada data divisi.</p>
    <?php else: ?>
        <div class="bar-chart">
            <?php foreach ($membersPerDivision as $row): ?>
                <?php $pct = $maxCount > 0 ? ($row['jumlah'] / $maxCount) * 100 : 0; ?>
                <div class="bar-chart-row">
                    <span class="bar-chart-label"><?= htmlspecialchars($row['divisi_id']) ?></span>
                    <span class="bar-chart-track">
                        <span class="bar-chart-fill" style="width: <?= (int) round($pct) ?>%"></span>
                    </span>
                    <span class="bar-chart-value"><?= (int) $row['jumlah'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="hint">Jumlah anggota per divisi<?= $isAdmin ? '' : ' pada proyek Anda' ?>.</p>
    <?php endif; ?>
</section>

<section class="card">
    <h2>Transaksi Terbaru</h2>
    <table class="table">
        <thead>
            <tr><th>Tanggal</th><th>Kode</th><th>Jenis</th><th>Jumlah</th><th>Proyek</th></tr>
        </thead>
        <tbody>
            <?php foreach ($latestTransactions as $t): ?>
                <?php $masuk = $t['jenis'] === 'in'; ?>
                <tr>
                    <td class="tabular" data-label="Tanggal"><?= htmlspecialchars($t['tanggal']) ?></td>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($t['transaksi_id']) ?></td>
                    <td data-label="Jenis"><span class="pill <?= $masuk ? 'pill-in' : 'pill-out' ?>"><?= $masuk ? 'Masuk' : 'Keluar' ?></span></td>
                    <td class="mono <?= $masuk ? 'in' : 'out' ?>" data-label="Jumlah"><?= ($masuk ? '+' : '−') . 'Rp ' . number_format((float) $t['jumlah'], 0, ',', '.') ?></td>
                    <td data-label="Proyek"><?= htmlspecialchars($t['namaproyek'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($latestTransactions)): ?>
                <tr><td colspan="5" class="empty">Belum ada transaksi.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>Proyek</h2>
    <table class="table">
        <thead>
            <tr><th>Kode</th><th>Nama</th><th>Kompetisi</th><th>Tanggal</th></tr>
        </thead>
        <tbody>
            <?php foreach ($projects as $p): ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($p['proyek_id']) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($p['namaproyek']) ?></td>
                    <td data-label="Kompetisi"><?= htmlspecialchars($p['namakompetisi'] ?? '—') ?></td>
                    <td data-label="Tanggal"><?= htmlspecialchars($p['tanggalkompetisi'] ?? '—') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($projects)): ?>
                <tr><td colspan="4" class="empty">Belum ada proyek.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</section>
