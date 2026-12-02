<?php $navCurrent = 'kpi'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>KPI</h1>
            <p>Nilai KPI member per periode (YYYY-MM), skala 0 sampai 100.</p>
        </div>
        <?php if ($isAdmin): ?>
        <button class="btn btn-primary" type="button" data-toggle="#new-kpi" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah KPI</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdmin): ?>
<section class="card" id="new-kpi" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah KPI</h2>
    <form method="post" action="/kpi">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>Member</span>
                <select name="nim" required>
                    <option value="" disabled selected>Pilih member</option>
                    <?php foreach ($members as $m): ?>
                        <option value="<?= htmlspecialchars($m['nim']) ?>"><?= htmlspecialchars($m['nim']) ?> · <?= htmlspecialchars($m['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>Periode</span><input name="periode" placeholder="2026-12" pattern="\d{4}-(0[1-9]|1[0-2])" required></label>
            <label><span>Nilai (0–100)</span><input type="number" name="nilaikpi" min="0" max="100" step="0.01" required></label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <h2>Daftar KPI</h2>
    <form method="get" action="/kpi" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="NIM atau nama"></label>
        <label><span>Periode</span>
            <select name="periode">
                <option value="">Semua</option>
                <?php foreach (($periods ?? []) as $p): ?>
                    <option value="<?= htmlspecialchars($p) ?>" <?= ($fperiode ?? '') === $p ? 'selected' : '' ?>><?= htmlspecialchars($p) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/kpi">Reset</a>
    </form>
    <table class="table">
        <thead><tr><th>Periode</th><th>Member</th><th>NIM</th><th>Nilai</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($kpis as $k): ?>
                <tr>
                    <td class="mono" data-label="Periode"><?= htmlspecialchars($k['periode']) ?></td>
                    <td data-label="Member"><?= htmlspecialchars($k['nama'] ?? '—') ?></td>
                    <td class="mono" data-label="NIM"><?= htmlspecialchars($k['nim']) ?></td>
                    <td class="tabular" data-label="Nilai"><strong><?= htmlspecialchars(number_format((float)$k['nilaikpi'], 2, ',', '.')) ?></strong></td>
                    <td class="actions" data-label="Aksi">
                        <?php if ($isAdmin): ?>
                        <button class="btn btn-ghost" type="button" data-toggle="#kpi-edit-<?= htmlspecialchars($k['nim'] . '-' . $k['periode']) ?>">Edit</button>
                        <?php $delMsg = 'Hapus KPI ' . ($k['nama'] ?? $k['nim']) . ' periode ' . $k['periode'] . '?'; ?>
                        <form class="inline-form" method="post" action="/kpi/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode($delMsg), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="nim" value="<?= htmlspecialchars($k['nim']) ?>">
                            <input type="hidden" name="periode" value="<?= htmlspecialchars($k['periode']) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                </tr>
                <?php if ($isAdmin): ?>
                <tr class="edit-row" id="kpi-edit-<?= htmlspecialchars($k['nim'] . '-' . $k['periode']) ?>" hidden>
                    <td colspan="5">
                        <div class="edit-panel">
                            <form method="post" action="/kpi/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="nim" value="<?= htmlspecialchars($k['nim']) ?>">
                                <input type="hidden" name="periode" value="<?= htmlspecialchars($k['periode']) ?>">
                                <div class="grid-form">
                                    <label><span>Member</span><input readonly value="<?= htmlspecialchars($k['nim']) ?> · <?= htmlspecialchars($k['nama'] ?? '') ?>"></label>
                                    <label><span>Periode</span><input readonly value="<?= htmlspecialchars($k['periode']) ?>"></label>
                                    <label><span>Nilai (0-100)</span><input type="number" name="nilaikpi" min="0" max="100" step="0.01" required value="<?= htmlspecialchars((string)(float)$k['nilaikpi']) ?>"></label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (empty($kpis)): ?><tr><td colspan="5" class="empty">Tidak ada data yang cocok.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
