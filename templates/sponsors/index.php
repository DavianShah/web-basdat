<?php $navCurrent = 'sponsors'; ?>
<?php $isAdminRole = ($user['role'] ?? '') === 'ADMIN'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Sponsor</h1>
            <p>Master data sponsor global.<?= !$isAdminRole ? ' Hanya admin yang dapat mengubah.' : '' ?></p>
        </div>
        <?php if ($isAdminRole): ?>
        <button class="btn btn-primary" type="button" data-toggle="#new-sponsors" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Sponsor</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdminRole): ?>
<section class="card" id="new-sponsors" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah sponsor</h2>
    <form method="post" action="/sponsors">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>Kode (3 char)</span><input name="sponsor_id" maxlength="3" pattern="[A-Za-z0-9]{3}" required placeholder="S01"></label>
            <label><span>Nama sponsor</span><input name="nama" maxlength="100" required></label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
        <span class="hint">Nama sponsor harus unik.</span>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <h2>Daftar sponsor</h2>
    <form method="get" action="/sponsors" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Kode atau nama"></label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/sponsors">Reset</a>
    </form>
    <table class="table">
        <thead><tr><th>Kode</th><th>Nama</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($sponsors as $s): $sid = $s['sponsor_id']; ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($sid) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($s['namasponsor']) ?></td>
                    <?php if (($user['role'] ?? '') === 'ADMIN'): ?>
                    <td class="actions">
                        <button class="btn btn-ghost" type="button" data-toggle="#spon-edit-<?= htmlspecialchars($sid) ?>">Edit</button>
                        <?php $delMsg = 'Hapus sponsor ' . $s['namasponsor'] . ' (' . $sid . ')? Sponsor yang masih dipakai transaksi tidak dapat dihapus.'; ?>
                        <form class="inline-form" method="post" action="/sponsors/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode($delMsg), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="sponsor_id" value="<?= htmlspecialchars($sid) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                    <?php else: ?><td class="actions" data-label="Aksi">—</td><?php endif; ?>
                </tr>
                <?php if (($user['role'] ?? '') === 'ADMIN'): ?>
                <tr class="edit-row" id="spon-edit-<?= htmlspecialchars($sid) ?>" hidden>
                    <td colspan="3">
                        <div class="edit-panel">
                            <form method="post" action="/sponsors/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="sponsor_id" value="<?= htmlspecialchars($sid) ?>">
                                <div class="grid-form">
                                    <label><span>Kode</span><input maxlength="3" readonly value="<?= htmlspecialchars($sid) ?>"></label>
                                    <label><span>Nama sponsor</span><input name="nama" maxlength="100" required value="<?= htmlspecialchars($s['namasponsor']) ?>"></label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (empty($sponsors)): ?><tr><td colspan="3" class="empty">Tidak ada data yang cocok.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
