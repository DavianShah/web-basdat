<?php $navCurrent = 'competitions'; ?>
<?php $isAdminRole = ($user['role'] ?? '') === 'ADMIN'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Kompetisi</h1>
            <p>Master data kompetisi global.<?= !$isAdminRole ? ' Hanya admin yang dapat mengubah.' : '' ?></p>
        </div>
        <?php if ($isAdminRole): ?>
        <button class="btn btn-primary" type="button" data-toggle="#new-competitions" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Kompetisi</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdminRole): ?>
<section class="card" id="new-competitions" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah kompetisi</h2>
    <form method="post" action="/competitions">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>Kode (3 char)</span><input name="kompetisi_id" maxlength="3" pattern="[A-Za-z0-9]{3}" required placeholder="K01"></label>
            <label><span>Nama kompetisi</span><input name="nama" maxlength="100" required></label>
            <label><span>Tanggal</span><input type="date" name="tanggal" required></label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
        <span class="hint">Kombinasi nama + tanggal harus unik.</span>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <h2>Daftar kompetisi</h2>
    <form method="get" action="/competitions" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Kode atau nama"></label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/competitions">Reset</a>
    </form>
    <table class="table">
        <thead><tr><th>Kode</th><th>Nama</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($competitions as $c): $cid = $c['kompetisi_id']; ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($cid) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($c['namakompetisi']) ?></td>
                    <td data-label="Tanggal"><?= htmlspecialchars($c['tanggalkompetisi']) ?></td>
                    <?php if (($user['role'] ?? '') === 'ADMIN'): ?>
                    <td class="actions" data-label="Aksi">
                        <button class="btn btn-ghost" type="button" data-toggle="#comp-edit-<?= htmlspecialchars($cid) ?>">Edit</button>
                        <?php $delMsg = 'Hapus kompetisi ' . $c['namakompetisi'] . ' (' . $cid . ')? Kompetisi yang masih dipakai proyek tidak dapat dihapus.'; ?>
                        <form class="inline-form" method="post" action="/competitions/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode($delMsg), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="kompetisi_id" value="<?= htmlspecialchars($cid) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                    <?php else: ?><td class="actions" data-label="Aksi">—</td><?php endif; ?>
                </tr>
                <?php if (($user['role'] ?? '') === 'ADMIN'): ?>
                <tr class="edit-row" id="comp-edit-<?= htmlspecialchars($cid) ?>" hidden>
                    <td colspan="4">
                        <div class="edit-panel">
                            <form method="post" action="/competitions/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="kompetisi_id" value="<?= htmlspecialchars($cid) ?>">
                                <div class="grid-form">
                                    <label><span>Kode</span><input maxlength="3" readonly value="<?= htmlspecialchars($cid) ?>"></label>
                                    <label><span>Nama kompetisi</span><input name="nama" maxlength="100" required value="<?= htmlspecialchars($c['namakompetisi']) ?>"></label>
                                    <label><span>Tanggal</span><input type="date" name="tanggal" required value="<?= htmlspecialchars($c['tanggalkompetisi']) ?>"></label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (empty($competitions)): ?><tr><td colspan="4" class="empty">Tidak ada data yang cocok.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
