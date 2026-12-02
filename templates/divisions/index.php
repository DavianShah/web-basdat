<?php $navCurrent = 'divisions'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<?php $isAdminRole = ($user['role'] ?? '') === 'ADMIN'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Divisi</h1>
            <p>Master data divisi riset klub.<?= !$isAdminRole ? ' Hanya admin yang dapat mengubah.' : '' ?></p>
        </div>
        <?php if ($isAdminRole): ?>
        <button class="btn btn-primary" type="button" data-toggle="#new-division" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Divisi</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdminRole): ?>
<section class="card" id="new-division" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah divisi</h2>
    <form method="post" action="/divisions">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>Kode (3 char)</span><input name="divisi_id" maxlength="3" pattern="[A-Za-z0-9]{3}" required placeholder="D01"></label>
            <label><span>Nama divisi</span><input name="nama" maxlength="50" required></label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
        <span class="hint">Nama divisi harus unik.</span>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <h2>Daftar divisi</h2>
    <form method="get" action="/divisions" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Kode atau nama"></label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/divisions">Reset</a>
    </form>
    <table class="table">
        <thead><tr><th>Kode</th><th>Nama</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($divisions as $d): $did = $d['divisi_id']; ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($did) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($d['namadivisi']) ?></td>
                    <?php if (($user['role'] ?? '') === 'ADMIN'): ?>
                    <td class="actions">
                        <button class="btn btn-ghost" type="button" data-toggle="#div-edit-<?= htmlspecialchars($did) ?>">Edit</button>
                        <?php $delMsg = 'Hapus divisi ' . $d['namadivisi'] . ' (' . $did . ')? Divisi yang masih dipakai member tidak dapat dihapus.'; ?>
                        <form class="inline-form" method="post" action="/divisions/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode($delMsg), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="divisi_id" value="<?= htmlspecialchars($did) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                    <?php else: ?><td class="actions" data-label="Aksi">—</td><?php endif; ?>
                </tr>
                <?php if (($user['role'] ?? '') === 'ADMIN'): ?>
                <tr class="edit-row" id="div-edit-<?= htmlspecialchars($did) ?>" hidden>
                    <td colspan="3">
                        <div class="edit-panel">
                            <form method="post" action="/divisions/update">
                                <?= $csrfField ?>
                                <div class="grid-form">
                                    <label><span>Kode</span><input name="divisi_id" maxlength="3" readonly value="<?= htmlspecialchars($did) ?>"></label>
                                    <label><span>Nama divisi</span><input name="nama" maxlength="50" required value="<?= htmlspecialchars($d['namadivisi']) ?>"></label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (empty($divisions)): ?><tr><td colspan="3" class="empty">Tidak ada data yang cocok.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
