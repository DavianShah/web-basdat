<?php $navCurrent = 'maintenance'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Maintenance</h1>
            <p>Riwayat perawatan fasilitas.<?= !$isAdmin ? ' Hanya admin yang dapat mengubah.' : '' ?></p>
        </div>
        <?php if ($isAdmin): ?>
        <button class="btn btn-primary" type="button" data-toggle="#new-maintenance" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Maintenance</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdmin): ?>
<section class="card" id="new-maintenance" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah maintenance</h2>
    <form method="post" action="/maintenance">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>Fasilitas</span>
                <select name="fasilitas_id" required>
                    <option value="" disabled selected>Pilih fasilitas</option>
                    <?php foreach ($facilities as $f): ?>
                        <option value="<?= htmlspecialchars($f['fasilitas_id']) ?>"><?= htmlspecialchars($f['fasilitas_id']) ?> · <?= htmlspecialchars($f['namafasilitas']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>Tanggal</span><input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required></label>
            <label><span>Keterangan</span><input name="keterangan" maxlength="255" required></label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <h2>Daftar maintenance</h2>
    <form method="get" action="/maintenance" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Fasilitas, tanggal, keterangan"></label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/maintenance">Reset</a>
    </form>
    <table class="table">
        <thead><tr><th>Tanggal</th><th>Fasilitas</th><th>Keterangan</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($records as $r): ?>
                <tr>
                    <td class="tabular" data-label="Tanggal"><?= htmlspecialchars($r['tanggalmaintenance']) ?></td>
                    <td data-label="Fasilitas"><?= htmlspecialchars($r['namafasilitas'] ?? '—') ?></td>
                    <td data-label="Keterangan"><?= htmlspecialchars($r['keterangan']) ?></td>
                    <td class="actions" data-label="Aksi">
                        <?php if ($isAdmin): ?>
                        <button class="btn btn-ghost" type="button" data-toggle="#mt-edit-<?= htmlspecialchars($r['fasilitas_id'] . '-' . $r['tanggalmaintenance']) ?>">Edit</button>
                        <form class="inline-form" method="post" action="/maintenance/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode('Hapus maintenance ' . ($r['namafasilitas'] ?? $r['fasilitas_id']) . ' tanggal ' . $r['tanggalmaintenance'] . '?'), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="fasilitas_id" value="<?= htmlspecialchars($r['fasilitas_id']) ?>">
                            <input type="hidden" name="tanggal" value="<?= htmlspecialchars($r['tanggalmaintenance']) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                </tr>
                <?php if ($isAdmin): ?>
                <tr class="edit-row" id="mt-edit-<?= htmlspecialchars($r['fasilitas_id'] . '-' . $r['tanggalmaintenance']) ?>" hidden>
                    <td colspan="4">
                        <div class="edit-panel">
                            <form method="post" action="/maintenance/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="fasilitas_id" value="<?= htmlspecialchars($r['fasilitas_id']) ?>">
                                <input type="hidden" name="tanggal" value="<?= htmlspecialchars($r['tanggalmaintenance']) ?>">
                                <div class="grid-form">
                                    <label><span>Fasilitas</span><input readonly value="<?= htmlspecialchars($r['fasilitas_id']) ?> · <?= htmlspecialchars($r['namafasilitas'] ?? '') ?>"></label>
                                    <label><span>Tanggal</span><input type="date" readonly value="<?= htmlspecialchars($r['tanggalmaintenance']) ?>"></label>
                                    <label><span>Keterangan</span><input name="keterangan" maxlength="255" required value="<?= htmlspecialchars($r['keterangan']) ?>"></label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
            <?php if (empty($records)): ?><tr><td colspan="4" class="empty">Tidak ada data yang cocok.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
