<?php $navCurrent = 'projects'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Proyek</h1>
            <p>Kelola proyek dan kompetisi terkait.</p>
        </div>
        <button class="btn btn-primary" type="button" data-toggle="#new-projects" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Proyek</button>
    </div>
</div>

<section class="card" id="new-projects" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah proyek</h2>
    <form method="post" action="/projects">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>Kode (3 char)</span>
                <input name="proyek_id" maxlength="3" pattern="[A-Za-z0-9]{3}" required placeholder="P01">
            </label>
            <label><span>Nama proyek</span>
                <input name="nama" maxlength="100" required placeholder="Nama proyek">
            </label>
            <label><span>Kompetisi</span>
                <select name="kompetisi_id" required>
                    <option value="" disabled selected>Pilih kompetisi</option>
                    <?php foreach ($competitions as $c): ?>
                        <option value="<?= htmlspecialchars($c['kompetisi_id']) ?>">
                            <?= htmlspecialchars($c['kompetisi_id']) ?> · <?= htmlspecialchars($c['namakompetisi']) ?> (<?= htmlspecialchars($c['tanggalkompetisi']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
    </form>
    <p class="hint">Kolom kompetisi dan penghapusan proyek terikat aturan FK/restriksi DB Fase 3.</p>
</section>

<section class="card">
    <h2>Daftar proyek</h2>
    <form method="get" action="/projects" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Kode atau nama proyek"></label>
        <label><span>Kompetisi</span>
            <select name="kompetisi">
                <option value="">Semua</option>
                <?php foreach ($competitions as $c): ?>
                    <option value="<?= htmlspecialchars($c['kompetisi_id']) ?>" <?= ($fkompetisi ?? '') === $c['kompetisi_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['namakompetisi']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/projects">Reset</a>
    </form>
    <table class="table">
        <thead>
            <tr><th>Kode</th><th>Nama</th><th>Kompetisi</th><th>Tanggal</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach ($projects as $p): ?>
                <?php $pid = $p['proyek_id']; ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($pid) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($p['namaproyek']) ?></td>
                    <td data-label="Kompetisi"><?= htmlspecialchars($p['namakompetisi'] ?? '—') ?></td>
                    <td data-label="Tanggal"><?= htmlspecialchars($p['tanggalkompetisi'] ?? '—') ?></td>
                    <td class="actions" data-label="Aksi">
                        <button class="btn btn-ghost" type="button" data-toggle="#edit-<?= htmlspecialchars($pid) ?>">Edit</button>
                        <form class="inline-form" method="post" action="/projects/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode('Hapus proyek ' . $p['namaproyek'] . ' (' . $pid . ')? Proyek yang masih memiliki transaksi tidak dapat dihapus.'), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="proyek_id" value="<?= htmlspecialchars($pid) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                <tr class="edit-row" id="edit-<?= htmlspecialchars($pid) ?>" hidden>
                    <td colspan="5">
                        <div class="edit-panel">
                            <form method="post" action="/projects/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="proyek_id" value="<?= htmlspecialchars($pid) ?>">
                                <div class="grid-form">
                                    <label><span>Nama proyek</span>
                                        <input name="nama" maxlength="100" required value="<?= htmlspecialchars($p['namaproyek']) ?>">
                                    </label>
                                    <label><span>Kompetisi</span>
                                        <select name="kompetisi_id" required>
                                            <?php foreach ($competitions as $c): ?>
                                                <option value="<?= htmlspecialchars($c['kompetisi_id']) ?>" <?= $c['kompetisi_id'] === $p['kompetisi_id'] ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($c['kompetisi_id']) ?> · <?= htmlspecialchars($c['namakompetisi']) ?>
                                                </option>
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
            <?php if (empty($projects)): ?>
                <tr><td colspan="5" class="empty">Tidak ada data yang cocok.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
