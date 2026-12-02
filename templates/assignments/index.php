<?php $navCurrent = 'assignments'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Penugasan</h1>
            <p>Member yang ditugaskan ke proyek beserta perannya.</p>
        </div>
        <button class="btn btn-primary" type="button" data-toggle="#new-assignments" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Penugasan</button>
    </div>
</div>

<section class="card" id="new-assignments" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah penugasan</h2>
    <form method="post" action="/assignments">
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
            <label><span>Proyek</span>
                <select name="proyek_id" required>
                    <option value="" disabled selected>Pilih proyek</option>
                    <?php foreach ($projects as $p): ?>
                        <option value="<?= htmlspecialchars($p['proyek_id']) ?>"><?= htmlspecialchars($p['proyek_id']) ?> · <?= htmlspecialchars($p['namaproyek']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>Role</span><input name="role" maxlength="50" required placeholder="Software Lead"></label>
            <label><span>Tanggal</span><input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required></label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
    </form>
</section>

<section class="card">
    <h2>Daftar penugasan</h2>
    <table class="table">
        <thead><tr><th>Tanggal</th><th>Member</th><th>NIM</th><th>Proyek</th><th>Role</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($assignments as $a): ?>
                <tr>
                    <td class="tabular" data-label="Tanggal"><?= htmlspecialchars($a['tanggalproyek']) ?></td>
                    <td data-label="Member"><?= htmlspecialchars($a['nama'] ?? '—') ?></td>
                    <td class="mono" data-label="NIM"><?= htmlspecialchars($a['nim']) ?></td>
                    <td data-label="Proyek"><?= htmlspecialchars($a['namaproyek'] ?? '—') ?></td>
                    <td data-label="Role"><span class="pill pill-neutral"><?= htmlspecialchars($a['role']) ?></span></td>
                    <td class="actions" data-label="Aksi">
                        <button class="btn btn-ghost" type="button" data-toggle="#asn-edit-<?= htmlspecialchars($a['nim'] . '-' . $a['proyek_id']) ?>">Edit</button>
                        <form class="inline-form" method="post" action="/assignments/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode('Hapus penugasan ' . ($a['nama'] ?? $a['nim']) . ' di proyek ' . ($a['namaproyek'] ?? $a['proyek_id']) . '?'), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="nim" value="<?= htmlspecialchars($a['nim']) ?>">
                            <input type="hidden" name="proyek_id" value="<?= htmlspecialchars($a['proyek_id']) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
                <tr class="edit-row" id="asn-edit-<?= htmlspecialchars($a['nim'] . '-' . $a['proyek_id']) ?>" hidden>
                    <td colspan="6">
                        <div class="edit-panel">
                            <form method="post" action="/assignments/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="nim" value="<?= htmlspecialchars($a['nim']) ?>">
                                <input type="hidden" name="proyek_id" value="<?= htmlspecialchars($a['proyek_id']) ?>">
                                <div class="grid-form">
                                    <label><span>Member</span><input readonly value="<?= htmlspecialchars($a['nim']) ?> · <?= htmlspecialchars($a['nama'] ?? '') ?>"></label>
                                    <label><span>Proyek</span><input readonly value="<?= htmlspecialchars($a['proyek_id']) ?> · <?= htmlspecialchars($a['namaproyek'] ?? '') ?>"></label>
                                    <label><span>Role</span><input name="role" maxlength="50" required value="<?= htmlspecialchars($a['role']) ?>"></label>
                                    <label><span>Tanggal</span><input type="date" name="tanggal" value="<?= htmlspecialchars($a['tanggalproyek']) ?>"></label>
                                </div>
                                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($assignments)): ?><tr><td colspan="6" class="empty">Belum ada penugasan.</td></tr><?php endif; ?>
        </tbody>
    </table>
</section>
