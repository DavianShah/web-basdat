<?php $navCurrent = 'tools'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Alat</h1>
            <p>Daftar peralatan dalam setiap fasilitas.<?= !$isAdmin ? ' Hanya admin yang dapat mengubah.' : '' ?></p>
        </div>
        <?php if ($isAdmin): ?>
        <button class="btn btn-primary" type="button" data-toggle="#new-tools" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Alat</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdmin): ?>
<section class="card" id="new-tools" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah alat</h2>
    <form method="post" action="/tools">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>Kode (4 char)</span><input name="alat_id" maxlength="4" pattern="[A-Za-z0-9]{4}" required placeholder="A001"></label>
            <label><span>Nama alat</span><input name="nama" maxlength="100" required></label>
            <label><span>Fasilitas</span>
                <select name="fasilitas_id" required>
                    <option value="" disabled selected>Pilih fasilitas</option>
                    <?php foreach ($facilities as $f): ?>
                        <option value="<?= htmlspecialchars($f['fasilitas_id']) ?>"><?= htmlspecialchars($f['fasilitas_id']) ?> · <?= htmlspecialchars($f['namafasilitas']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <h2>Daftar alat</h2>
    <form method="get" action="/tools" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Kode, nama, fasilitas"></label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/tools">Reset</a>
    </form>
    <table class="table">
        <thead><tr><th>Kode</th><th>Nama</th><th>Fasilitas</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($tools as $t): ?>
                <tr>
                    <td class="mono" data-label="Kode"><?= htmlspecialchars($t['alat_id']) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($t['namaalat']) ?></td>
                    <td data-label="Fasilitas"><?= htmlspecialchars($t['namafasilitas'] ?? '—') ?></td>
                    <td class="actions" data-label="Aksi">
                        <?php if ($isAdmin): ?>
                        <button class="btn btn-ghost" type="button" data-toggle="#tool-edit-<?= htmlspecialchars($t['alat_id']) ?>">Edit</button>
                        <form class="inline-form" method="post" action="/tools/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode('Hapus alat ' . $t['namaalat'] . ' (' . $t['alat_id'] . ')?'), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="alat_id" value="<?= htmlspecialchars($t['alat_id']) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                </tr>
                <?php if ($isAdmin): ?>
                <tr class="edit-row" id="tool-edit-<?= htmlspecialchars($t['alat_id']) ?>" hidden>
                    <td colspan="4">
                        <div class="edit-panel">
                            <form method="post" action="/tools/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="alat_id" value="<?= htmlspecialchars($t['alat_id']) ?>">
                                <div class="grid-form">
                                    <label><span>Kode</span><input maxlength="4" readonly value="<?= htmlspecialchars($t['alat_id']) ?>"></label>
                                    <label><span>Nama alat</span><input name="nama" maxlength="100" required value="<?= htmlspecialchars($t['namaalat']) ?>"></label>
                                    <label><span>Fasilitas</span>
                                        <select name="fasilitas_id" required>
                                            <?php foreach ($facilities as $f): ?>
                                                <option value="<?= htmlspecialchars($f['fasilitas_id']) ?>" <?= $f['fasilitas_id'] === ($t['fasilitas_id'] ?? '') ? 'selected' : '' ?>><?= htmlspecialchars($f['fasilitas_id']) ?> · <?= htmlspecialchars($f['namafasilitas']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (empty($tools)): ?><tr><td colspan="4" class="empty">Tidak ada data yang cocok.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
