<?php $navCurrent = 'members'; ?>
<?php $createOpen = !empty($flash) && $flash['type'] === 'error'; ?>
<div class="page-header">
    <div class="page-header-row">
        <div>
            <h1>Member</h1>
            <p><?= count($members) ?> anggota terdaftar di <?= count($divisions) ?> divisi riset.</p>
        </div>
        <?php if ($isAdmin): ?>
        <button class="btn btn-primary" type="button" data-toggle="#new-members" aria-expanded="<?= $createOpen ? 'true' : 'false' ?>">Tambah Member</button>
        <?php endif; ?>
    </div>
</div>

<?php if ($isAdmin): ?>
<section class="card" id="new-members" <?= $createOpen ? '' : 'hidden' ?>>
    <h2>Tambah member</h2>
    <form method="post" action="/members">
        <?= $csrfField ?>
        <div class="grid-form">
            <label><span>NIM (11 char)</span><input name="nim" maxlength="11" pattern="[A-Za-z0-9]{11}" required placeholder="M0403251001"></label>
            <label><span>Nama</span><input name="nama" maxlength="100" required></label>
            <label><span>Divisi</span>
                <select name="divisi_id" required>
                    <option value="" disabled selected>Pilih divisi</option>
                    <?php foreach ($divisions as $d): ?>
                        <option value="<?= htmlspecialchars($d['divisi_id']) ?>"><?= htmlspecialchars($d['divisi_id']) ?> · <?= htmlspecialchars($d['namadivisi']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label><span>Tanggal gabung</span><input type="date" name="tanggal" value="<?= date('Y-m-d') ?>" required></label>
            <label><span>No. HP (opsional)</span><input name="nohp" maxlength="15" placeholder="08xxxxxxxxxx"></label>
            <label><span>Mentor (opsional)</span>
                <select name="nim_mentor">
                    <option value="">Tanpa mentor</option>
                    <?php foreach ($mentors as $m): ?>
                        <option value="<?= htmlspecialchars($m['nim']) ?>"><?= htmlspecialchars($m['nim']) ?> · <?= htmlspecialchars($m['nama']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <button class="btn btn-primary" type="submit">Tambah</button>
        <span class="hint">Mentor tidak boleh sama dengan member yang bersangkutan.</span>
    </form>
</section>
<?php endif; ?>

<section class="card">
    <h2>Daftar member</h2>
    <form method="get" action="/members" class="toolbar">
        <label><span>Cari</span><input name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="NIM atau nama"></label>
        <label><span>Divisi</span>
            <select name="divisi">
                <option value="">Semua</option>
                <?php foreach ($divisions as $d): ?>
                    <option value="<?= htmlspecialchars($d['divisi_id']) ?>" <?= ($fdivisi ?? '') === $d['divisi_id'] ? 'selected' : '' ?>><?= htmlspecialchars($d['divisi_id']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label><span>Peran</span>
            <select name="peran">
                <?php foreach (['' => 'Semua', 'software' => 'Software', 'electrical' => 'Electrical', 'mechanical' => 'Mechanical', 'none' => 'Tanpa peran'] as $val => $label): ?>
                    <option value="<?= $val ?>" <?= ($fperan ?? '') === $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn btn-ghost" type="submit">Terapkan</button>
        <a class="btn btn-ghost" href="/members">Reset</a>
    </form>
    <table class="table">
        <thead><tr><th>NIM</th><th>Nama</th><th>Divisi</th><th>Tanggal Gabung</th><th>No. HP</th><th>Mentor</th><th>Aksi</th></tr></thead>
        <tbody>
            <?php foreach ($members as $m): ?>
                <tr>
                    <td class="mono" data-label="NIM"><?= htmlspecialchars($m['nim']) ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($m['nama']) ?></td>
                    <td data-label="Divisi"><?= htmlspecialchars($m['namadivisi'] ?? '—') ?></td>
                    <td class="tabular" data-label="Tanggal Gabung"><?= htmlspecialchars($m['tanggalgabung']) ?></td>
                    <td class="mono" data-label="No. HP"><?= htmlspecialchars($m['nohp'] ?? '—') ?></td>
                    <td data-label="Mentor"><?= htmlspecialchars($m['nama_mentor'] ?? '—') ?></td>
                    <td class="actions" data-label="Aksi">
                        <?php if ($isAdmin): ?>
                        <button class="btn btn-ghost" type="button" data-toggle="#mem-edit-<?= htmlspecialchars($m['nim']) ?>">Edit</button>
                        <?php $delMsg = 'Hapus member ' . $m['nama'] . ' (' . $m['nim'] . ')?'; ?>
                        <form class="inline-form" method="post" action="/members/delete" onsubmit="return confirm(<?= htmlspecialchars(json_encode($delMsg), ENT_QUOTES) ?>);">
                            <?= $csrfField ?>
                            <input type="hidden" name="nim" value="<?= htmlspecialchars($m['nim']) ?>">
                            <button class="btn btn-danger" type="submit">Hapus</button>
                        </form>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                </tr>
                <?php if ($isAdmin): ?>
                <tr class="edit-row" id="mem-edit-<?= htmlspecialchars($m['nim']) ?>" hidden>
                    <td colspan="7">
                        <div class="edit-panel">
                            <form method="post" action="/members/update">
                                <?= $csrfField ?>
                                <input type="hidden" name="nim" value="<?= htmlspecialchars($m['nim']) ?>">
                                <div class="grid-form">
                                    <label><span>NIM</span><input maxlength="11" readonly value="<?= htmlspecialchars($m['nim']) ?>"></label>
                                    <label><span>Nama</span><input name="nama" maxlength="100" required value="<?= htmlspecialchars($m['nama']) ?>"></label>
                                    <label><span>Divisi</span>
                                        <select name="divisi_id" required>
                                            <?php foreach ($divisions as $d): ?>
                                                <option value="<?= htmlspecialchars($d['divisi_id']) ?>" <?= $d['divisi_id'] === ($m['divisi_id'] ?? '') ? 'selected' : '' ?>><?= htmlspecialchars($d['divisi_id']) ?> · <?= htmlspecialchars($d['namadivisi']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                    <label><span>Tanggal gabung</span><input type="date" name="tanggal" value="<?= htmlspecialchars($m['tanggalgabung']) ?>"></label>
                                    <label><span>No. HP (opsional)</span><input name="nohp" maxlength="15" value="<?= htmlspecialchars($m['nohp'] ?? '') ?>"></label>
                                    <label><span>Mentor (opsional)</span>
                                        <select name="nim_mentor">
                                            <option value="">Tanpa mentor</option>
                                            <?php foreach ($mentors as $mm): if ($mm['nim'] === $m['nim']) continue; ?>
                                                <option value="<?= htmlspecialchars($mm['nim']) ?>" <?= $mm['nim'] === ($m['nim_mentor'] ?? '') ? 'selected' : '' ?>><?= htmlspecialchars($mm['nim']) ?> · <?= htmlspecialchars($mm['nama']) ?></option>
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
            <?php if (empty($members)): ?><tr><td colspan="7" class="empty">Tidak ada data yang cocok.</td></tr><?php endif; ?>
        </tbody>
    </table>
    <?php if (!empty($paginator)) { echo $paginator->render(); } ?>
</section>
