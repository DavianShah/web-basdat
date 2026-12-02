<?php $navCurrent = 'reports'; $isAdminRole = ($user['role'] ?? '') === 'ADMIN'; ?>
<div class="page-header">
    <h1>Laporan</h1>
    <p>Ringkasan data klub<?= $isAdminRole ? '' : ' (proyek milik Anda)' ?>.</p>
</div>

<section class="card">
    <h2>Member per Divisi</h2>
    <table class="table">
        <thead><tr><th>Divisi</th><th>Nama</th><th>Software</th><th>Electrical</th><th>Mechanical</th><th>Total</th></tr></thead>
        <tbody>
            <?php foreach ($membersPerDivision as $r): ?>
                <tr>
                    <td class="mono" data-label="Divisi"><?= htmlspecialchars($r['divisi_id']) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($r['namadivisi']) ?></td>
                    <td class="tabular" data-label="Software"><?= (int) $r['software'] ?></td>
                    <td class="tabular" data-label="Electrical"><?= (int) $r['electrical'] ?></td>
                    <td class="tabular" data-label="Mechanical"><?= (int) $r['mechanical'] ?></td>
                    <td class="tabular" data-label="Total"><?= (int) $r['total'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($membersPerDivision)): ?><tr><td colspan="6" class="empty">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>Proyek per Kompetisi</h2>
    <table class="table">
        <thead><tr><th>Kompetisi</th><th>Tanggal</th><th>Kode</th><th>Nama Proyek</th><th>Ukuran Tim</th></tr></thead>
        <tbody>
            <?php foreach ($projectsPerCompetition as $r): ?>
                <tr>
                    <td data-label="Kompetisi"><?= htmlspecialchars($r['namakompetisi']) ?></td>
                    <td class="tabular" data-label="Tanggal"><?= htmlspecialchars($r['tanggalkompetisi']) ?></td>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($r['proyek_id'] ?? '—') ?></td>
                    <td data-label="Nama Proyek"><?= htmlspecialchars($r['namaproyek'] ?? '—') ?></td>
                    <td class="tabular" data-label="Ukuran Tim"><?= (int) $r['team_size'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($projectsPerCompetition)): ?><tr><td colspan="5" class="empty">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>Pemasukan, Pengeluaran, dan Saldo per Proyek</h2>
    <table class="table">
        <thead><tr><th>Kode</th><th>Nama Proyek</th><th>Masuk</th><th>Keluar</th><th>Saldo</th></tr></thead>
        <tbody>
            <?php foreach ($financePerProject as $r): ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($r['proyek_id']) ?></td>
                    <td data-label="Nama Proyek"><?= htmlspecialchars($r['namaproyek']) ?></td>
                    <td class="mono in" data-label="Masuk">Rp <?= number_format((float) $r['masuk'], 0, ',', '.') ?></td>
                    <td class="mono out" data-label="Keluar">Rp <?= number_format((float) $r['keluar'], 0, ',', '.') ?></td>
                    <td class="mono" data-label="Saldo">Rp <?= number_format((float) $r['saldo'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($financePerProject)): ?><tr><td colspan="5" class="empty">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>Total Pendanaan per Sponsor</h2>
    <p class="hint">Hanya dihitung dari transaksi masuk.</p>
    <table class="table">
        <thead><tr><th>Kode</th><th>Nama Sponsor</th><th>Total Pendanaan</th></tr></thead>
        <tbody>
            <?php foreach ($fundingPerSponsor as $r): ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($r['sponsor_id']) ?></td>
                    <td data-label="Nama Sponsor"><?= htmlspecialchars($r['namasponsor']) ?></td>
                    <td class="mono in" data-label="Total Pendanaan">Rp <?= number_format((float) $r['total'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($fundingPerSponsor)): ?><tr><td colspan="3" class="empty">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>Riwayat Maintenance per Fasilitas</h2>
    <table class="table">
        <thead><tr><th>Kode</th><th>Fasilitas</th><th>Jumlah Maintenance</th><th>Jumlah Alat</th></tr></thead>
        <tbody>
            <?php foreach ($maintenancePerFacility as $r): ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($r['fasilitas_id']) ?></td>
                    <td data-label="Fasilitas"><?= htmlspecialchars($r['namafasilitas']) ?></td>
                    <td class="tabular" data-label="Jumlah Maintenance"><?= (int) $r['jumlah_maintenance'] ?></td>
                    <td class="tabular" data-label="Jumlah Alat"><?= (int) $r['jumlah_alat'] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($maintenancePerFacility)): ?><tr><td colspan="4" class="empty">Belum ada data.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>KPI per Periode</h2>
    <form method="get" action="/reports" class="toolbar">
        <label><span>Periode</span>
            <select name="periode">
                <?php foreach ($periods as $p): ?>
                    <option value="<?= htmlspecialchars($p) ?>" <?= $selectedPeriod === $p ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/reports">Reset</a>
    </form>
    <p class="hint">Periode <?= htmlspecialchars((string) $selectedPeriod) ?>.</p>
    <table class="table">
        <thead><tr><th>NIM</th><th>Nama</th><th>Periode</th><th>Nilai KPI</th></tr></thead>
        <tbody>
            <?php foreach ($kpiRows as $r): ?>
                <tr>
                    <td class="mono" data-label="NIM"><?= htmlspecialchars($r['nim']) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($r['nama'] ?? '—') ?></td>
                    <td class="mono" data-label="Periode"><?= htmlspecialchars($r['periode']) ?></td>
                    <td class="tabular" data-label="Nilai KPI"><strong><?= htmlspecialchars(number_format((float) $r['nilaikpi'], 2, ',', '.')) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($kpiRows)): ?><tr><td colspan="4" class="empty">Belum ada data KPI pada periode ini.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>

<section class="card">
    <h2>Mentor dan Mentee</h2>
    <table class="table">
        <thead><tr><th>Mentor</th><th>Mentee</th></tr></thead>
        <tbody>
            <?php foreach ($mentors as $r): ?>
                <tr>
                    <td data-label="Mentor"><?= htmlspecialchars($r['mentor_nama']) ?> (<?= htmlspecialchars($r['mentor_nim']) ?>)</td>
                    <td data-label="Mentee"><?= htmlspecialchars($r['mentee_nama']) ?> (<?= htmlspecialchars($r['mentee_nim']) ?>)</td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($mentors)): ?><tr><td colspan="2" class="empty">Belum ada relasi mentor.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>
