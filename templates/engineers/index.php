<?php $navCurrent = 'engineers'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<?php
$types = [
    'software'   => ['title' => 'Software Engineer', 'short' => 'Software'],
    'electrical' => ['title' => 'Electrical Engineer', 'short' => 'Electrical'],
    'mechanical' => ['title' => 'Mechanical Engineer', 'short' => 'Mechanical'],
];
?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Engineer</h1>
            <p>Kelola spesialisasi engineer. Setiap member hanya dapat memiliki satu subclass.</p>
        </div>
        <?php if ($isAdmin): ?>
        <button class="btn btn-primary" type="button" data-toggle="#new-engineers" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Engineer</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdmin): ?>
<section class="card" id="new-engineers" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah engineer</h2>
    <form method="post" action="/engineers">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>Jenis</span>
                <select name="type" required>
                    <?php foreach ($types as $key => $t): ?>
                        <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($t['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>Member</span>
                <select name="nim" required>
                    <option value="" disabled selected>Pilih member</option>
                    <?php foreach ($available as $m): ?>
                        <option value="<?= htmlspecialchars($m['nim']) ?>"><?= htmlspecialchars($m['nim']) ?> · <?= htmlspecialchars($m['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>Keahlian</span><input name="keahlian" maxlength="100" required placeholder="Robot Operating System"></label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
        <span class="hint">Hanya member yang belum menjadi engineer yang dapat ditambahkan.</span>
    </form>
</section>
<?php endif; ?>

<?php foreach ($types as $key => $t): $entries = $grouped[$key] ?? []; ?>
<section class="card">
    <div class="card-section-head">
        <h2><?= htmlspecialchars($t['title']) ?></h2>
        <span class="pill pill-neutral"><?= count($entries) ?> anggota</span>
    </div>
    <?php if (!empty($entries)): ?>
    <table class="table">
        <thead><tr><th>NIM</th><th>Nama</th><th>Divisi</th><th>Keahlian</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($entries as $e): ?>
                <tr>
                    <td class="mono" data-label="NIM"><?= htmlspecialchars($e['nim']) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($e['nama'] ?? '—') ?></td>
                    <td data-label="Divisi"><?= htmlspecialchars($e['namadivisi'] ?? '—') ?></td>
                    <td data-label="Keahlian"><?= htmlspecialchars($e['keahlian']) ?></td>
                    <td class="actions" data-label="Aksi">
                        <?php if ($isAdmin): ?>
                        <button class="btn btn-ghost" type="button" data-toggle="#eng-edit-<?= htmlspecialchars($key . '-' . $e['nim']) ?>">Edit</button>
                        <form class="inline-form" method="post" action="/engineers/delete">
                            <?= $csrfField ?>
                            <input type="hidden" name="type" value="<?= htmlspecialchars($key) ?>">
                            <input type="hidden" name="nim" value="<?= htmlspecialchars($e['nim']) ?>">
                            <?php $delMsg = 'Hapus engineer ' . ($e['nama'] ?? $e['nim']) . ' dari ' . $t['title'] . '?'; ?>
                        <button class="btn btn-danger" type="submit" onclick="return confirm(<?= htmlspecialchars(json_encode($delMsg), ENT_QUOTES) ?>);">Hapus</button>
                        </form>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                </tr>
                <?php if ($isAdmin): ?>
                <tr class="edit-row" id="eng-edit-<?= htmlspecialchars($key . '-' . $e['nim']) ?>" hidden>
                    <td colspan="5">
                        <div class="edit-panel">
                            <form method="post" action="/engineers/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="type" value="<?= htmlspecialchars($key) ?>">
                                <input type="hidden" name="nim" value="<?= htmlspecialchars($e['nim']) ?>">
                                <div class="grid-form">
                                    <label><span>NIM</span><input readonly value="<?= htmlspecialchars($e['nim']) ?>"></label>
                                    <label><span>Keahlian</span><input name="keahlian" maxlength="100" required value="<?= htmlspecialchars($e['keahlian']) ?>"></label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p class="empty">Belum ada data <?= htmlspecialchars($t['short']) ?> engineer.</p>
    <?php endif; ?>
</section>
<?php endforeach; ?>
