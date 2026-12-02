<?php $navCurrent = 'facilities'; ?>
<?php $isAdminRole = ($user['role'] ?? '') === 'ADMIN'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Fasilitas</h1>
            <p>Master data fasilitas laboratorium.<?= !$isAdminRole ? ' Hanya admin yang dapat mengubah.' : '' ?></p>
        </div>
        <?php if ($isAdminRole): ?>
        <button class="btn btn-primary" type="button" data-toggle="#new-facilities" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Fasilitas</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdminRole): ?>
<section class="card" id="new-facilities" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah fasilitas</h2>
    <form method="post" action="/facilities">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>Kode (3 char)</span><input name="fasilitas_id" maxlength="3" pattern="[A-Za-z0-9]{3}" required placeholder="F01"></label>
            <label><span>Nama fasilitas</span><input name="nama" maxlength="100" required></label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
        <span class="hint">Nama fasilitas harus unik.</span>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <h2>Daftar fasilitas</h2>
    <form method="get" action="/facilities" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Kode atau nama"></label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/facilities">Reset</a>
    </form>
    <table class="table">
        <thead><tr><th>Kode</th><th>Nama</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($facilities as $f): $fid = $f['fasilitas_id']; ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($fid) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($f['namafasilitas']) ?></td>
                    <?php if (($user['role'] ?? '') === 'ADMIN'): ?>
                    <td class="actions" data-label="Aksi">
                        <button class="btn btn-ghost" type="button" data-toggle="#fac-edit-<?= htmlspecialchars($fid) ?>">Edit</button>
                        <?php $delMsg = 'Hapus fasilitas ' . $f['namafasilitas'] . ' (' . $fid . ')? Fasilitas yang masih dipakai alat atau maintenance tidak dapat dihapus.'; ?>
                        <form class="inline-form" method="post" action="/facilities/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode($delMsg), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="fasilitas_id" value="<?= htmlspecialchars($fid) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                    <?php else: ?><td class="actions" data-label="Aksi">—</td><?php endif; ?>
                </tr>
                <?php if (($user['role'] ?? '') === 'ADMIN'): ?>
                <tr class="edit-row" id="fac-edit-<?= htmlspecialchars($fid) ?>" hidden>
                    <td colspan="3">
                        <div class="edit-panel">
                            <form method="post" action="/facilities/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="fasilitas_id" value="<?= htmlspecialchars($fid) ?>">
                                <div class="grid-form">
                                    <label><span>Kode</span><input maxlength="3" readonly value="<?= htmlspecialchars($fid) ?>"></label>
                                    <label><span>Nama fasilitas</span><input name="nama" maxlength="100" required value="<?= htmlspecialchars($f['namafasilitas']) ?>"></label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (empty($facilities)): ?><tr><td colspan="3" class="empty">Tidak ada data yang cocok.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
