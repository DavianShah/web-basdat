<?php $navCurrent = 'transactions'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Transaksi</h1>
            <p>Kelola transaksi masuk dan keluar. Sponsor hanya untuk transaksi masuk.</p>
        </div>
        <button class="btn btn-primary" type="button" data-toggle="#new-transactions" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Transaksi</button>
    </div>
</div>

<section class="grid-3">
    <div class="card stat"><div class="stat-label">Masuk</div><div class="stat-value in">Rp <?= number_format($summary['masuk'], 0, ',', '.') ?></div></div>
    <div class="card stat"><div class="stat-label">Keluar</div><div class="stat-value out">Rp <?= number_format($summary['keluar'], 0, ',', '.') ?></div></div>
    <div class="card stat"><div class="stat-label">Saldo</div><div class="stat-value">Rp <?= number_format($summary['saldo'], 0, ',', '.') ?></div></div>
</section>

<section class="card" id="new-transactions" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah transaksi</h2>
    <form method="post" action="/transactions">
        <?= $csrfField ?>
        <div class="grid-form wide">
            <label><span>Kode (4 char)</span><input name="transaksi_id" maxlength="4" pattern="[A-Za-z0-9]{4}" required placeholder="T001"></label>
            <label><span>Jenis</span>
                <select name="jenis" required data-jenis-select data-sponsor="#sponsor-new">
                    <option value="in">Masuk</option>
                    <option value="out">Keluar</option>
                </select>
            </label>
            <label><span>Jumlah</span><input type="number" name="jumlah" min="0.01" step="0.01" required></label>
            <label><span>Tanggal</span><input type="date" name="tanggal" required></label>
            <label><span>Proyek</span>
                <select name="proyek_id" required>
                    <option value="" disabled selected>Pilih proyek</option>
                    <?php foreach ($projects as $p): ?>
                        <option value="<?= htmlspecialchars($p['proyek_id']) ?>"><?= htmlspecialchars($p['proyek_id']) ?> · <?= htmlspecialchars($p['namaproyek']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>Sponsor (opsional)</span>
                <select name="sponsor_id" id="sponsor-new">
                    <option value="">Tanpa sponsor</option>
                    <?php foreach ($sponsors as $s): ?>
                        <option value="<?= htmlspecialchars($s['sponsor_id']) ?>"><?= htmlspecialchars($s['sponsor_id']) ?> · <?= htmlspecialchars($s['namasponsor']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
        <span class="hint">Kolom sponsor hanya berlaku untuk transaksi jenis "Masuk".</span>
    </form>
</section>

<section class="card">
    <h2>Daftar transaksi</h2>
    <form method="get" action="/transactions" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Kode atau nama proyek"></label>
        <label><span>Jenis</span>
            <select name="jenis">
                <?php foreach (['' => 'Semua', 'in' => 'Masuk', 'out' => 'Keluar'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= ($fjenis ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label><span>Proyek</span>
            <select name="proyek">
                <option value="">Semua</option>
                <?php foreach ($projects as $p): ?>
                    <option value="<?= htmlspecialchars($p['proyek_id']) ?>" <?= ($fproyek ?? '') === $p['proyek_id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['proyek_id']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/transactions">Reset</a>
    </form>
    <table class="table">
        <thead>
            <tr><th>Kode</th><th>Jenis</th><th>Jumlah</th><th>Tanggal</th><th>Proyek</th><th>Sponsor</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach ($transactions as $t): ?>
                <?php $id = $t['transaksi_id']; $masuk = $t['jenis'] === 'in'; ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($id) ?></td>
                    <td data-label="Jenis"><span class="pill <?= $masuk ? 'pill-in' : 'pill-out' ?>"><?= $masuk ? 'Masuk' : 'Keluar' ?></span></td>
                    <td class="mono <?= $masuk ? 'in' : 'out' ?>" data-label="Jumlah"><?= ($masuk ? '+' : '−') . 'Rp ' . number_format((float) $t['jumlah'], 0, ',', '.') ?></td>
                    <td data-label="Tanggal"><?= htmlspecialchars($t['tanggal']) ?></td>
                    <td data-label="Proyek"><?= htmlspecialchars($t['namaproyek'] ?? '—') ?></td>
                    <td data-label="Sponsor"><?= htmlspecialchars($t['namasponsor'] ?? '—') ?></td>
                    <td class="actions" data-label="Aksi">
                        <button class="btn btn-ghost" type="button" data-toggle="#trx-edit-<?= htmlspecialchars($id) ?>">Edit</button>
                        <form class="inline-form" method="post" action="/transactions/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode('Hapus transaksi ' . $id . ' (' . ($t['namaproyek'] ?? '') . ')?'), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="transaksi_id" value="<?= htmlspecialchars($id) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                <tr class="edit-row" id="trx-edit-<?= htmlspecialchars($id) ?>" hidden>
                    <td colspan="7">
                        <div class="edit-panel">
                            <form method="post" action="/transactions/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="transaksi_id" value="<?= htmlspecialchars($id) ?>">
                                <div class="grid-form wide">
                                    <label><span>Jenis</span>
                                        <select name="jenis" required data-jenis-select data-sponsor="#sponsor-edit-<?= htmlspecialchars($id) ?>">
                                            <option value="in" <?= $masuk ? 'selected' : '' ?>>Masuk</option>
                                            <option value="out" <?= !$masuk ? 'selected' : '' ?>>Keluar</option>
                                        </select>
                                    </label>
                                    <label><span>Jumlah</span><input type="number" name="jumlah" min="0.01" step="0.01" required value="<?= htmlspecialchars((string) (float) $t['jumlah']) ?>"></label>
                                    <label><span>Tanggal</span><input type="date" name="tanggal" required value="<?= htmlspecialchars($t['tanggal']) ?>"></label>
                                    <label><span>Proyek</span>
                                        <select name="proyek_id" required>
                                            <?php foreach ($projects as $p): ?>
                                                <option value="<?= htmlspecialchars($p['proyek_id']) ?>" <?= $p['proyek_id'] === $t['proyek_id'] ? 'selected' : '' ?>><?= htmlspecialchars($p['proyek_id']) ?> · <?= htmlspecialchars($p['namaproyek']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                    <label><span>Sponsor</span>
                                        <select name="sponsor_id" id="sponsor-edit-<?= htmlspecialchars($id) ?>">
                                            <option value="">Tanpa sponsor</option>
                                            <?php foreach ($sponsors as $s): ?>
                                                <option value="<?= htmlspecialchars($s['sponsor_id']) ?>" <?= $s['sponsor_id'] === $t['sponsor_id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['sponsor_id']) ?> · <?= htmlspecialchars($s['namasponsor']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($transactions)): ?>
                <tr><td colspan="7" class="empty">Tidak ada data yang cocok.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
<script>
// Sponsor hanya aktif saat jenis transaksi = Masuk.
function syncSponsor(select) {
    const sponsor = document.querySelector(select.dataset.sponsor);
    if (!sponsor) return;
    const masuk = select.value === 'in';
    sponsor.disabled = !masuk;
    if (!masuk) sponsor.value = '';
}
document.querySelectorAll('[data-jenis-select]').forEach(select => {
    select.addEventListener('change', () => syncSponsor(select));
    syncSponsor(select);
});
</script>
