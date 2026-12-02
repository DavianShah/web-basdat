# FIXLOG — Perbaikan hasil code review (round 1)

Status: DONE / PARTIAL / SKIPPED per item prompt.

## Phase 1 — Keamanan & kebenaran
- IDOR TransactionController::store — **DONE**. Cek `Auth::canAccessProject()` pada proyek asal (`TransactionModel::find`) sebelum update, selain proyek tujuan. Bukti curl: pemimpin coba ubah T005 (P03) → 500/flash, baris DB tak berubah.
- IDOR AssignmentController & ProjectController — **DONE**. Keduanya mengunci `find(nim,proyek_id)`/`find(proyek_id)` dengan `canAccessProject`, sehingga update tak bisa menyentuh proyek lain; cek ulang tetap dipertahankan.
- Scope data PEMIMPIN (Member, KPI, Engineer; nohp disembunyikan) — **DONE**. `MemberModel::allForScope` (JOIN penugasan), `KpiModel::allForScope`, `EngineerModel::allGrouped(scope)`. Divisi/Fasilitas/Alat/Maintenance tetap read-only. ADMIN tak berubah. Bukti curl: pemimpin lihat 3 member P01, nohp=0 baris, hanya P01 di transaksi.
- confirm() apostrof — **DONE**. 12/12 template pakai `json_encode` + `htmlspecialchars(..., ENT_QUOTES)`. Uji nama `O'Brien "Test"` lolos.
- dbMessage — **DONE**. Peta constraint + SQLSTATE (23505/23503/23514/23502/22003/22007/22008/22001), fallback generik terakhir, tak pernah tampilkan detail DB.
- Hardening — **DONE**. Cookie httponly/samesite=Lax/secure(HTTPS). display_errors off + log + front controller try/catch → halaman 500 polos tanpa bocor host/user (diuji DB dimatikan). Header X-Frame-Options/X-Content-Type-Options/Referrer-Policy. Throttle login 5 gagal/10 menit, kunci 3 menit.

## Phase 2 — Pisah create & update
- 12/12 entitas — **DONE**. `POST /<entity>` = create (tolak kode duplikat), `POST /<entity>/update` = update (tolak bila baris tak ada). Rute didaftarkan di `public/index.php`. Kunci komposit (kpi, penugasan, maintenance, engineer) tak diubah saat update. Bukti psql: duplikat ditolak, baris asli tak berubah; update normal tetap jalan.

## Phase 3 — UI edit tiap entitas
- 12/12 entitas punya baris edit inline — **DONE**. Skrip toggle dipindah ke `templates/layout.php`. Edit projects & transactions diarahkan ke `/update`. Tombol Edit mengikuti guard yang sama dengan create (admin untuk mayoritas; penugasan tampil bagi yang boleh).

## Phase 4 — Pencarian, filter, paginasi
- **DONE**. `src/Paginator.php` (PER_PAGE=10, `?page=N`, render prev/next + "Halaman X dari Y", mempertahankan filter via `$_GET`). Members: `q` (nim/nama, ILIKE), `divisi`, `peran` (software/electrical/mechanical/none, dari tabel subclass). Transactions: `q` (kode/nama proyek), `jenis`, `proyek`. Projects: `q`, `kompetisi`. KPI: `q`, `periode` (daftar periode dari DB). Sisanya: `q` + paginasi via `Controller::filterByQuery` (in-memory, tanpa konkatenasi SQL input). Semua query DB pakai prepared statement. Scope pemimpin tetap berlaku. CSS `.pager` ditambah. Bukti curl: /members halaman 1 = 10 baris, halaman 2 = 5 baris, `?peran=software` = 5 baris, filter kombinasi `?divisi=D01&peran=electrical` 200.

## Phase 5 — Mobile & UI polish
- **DONE**. Tab "Lainnya" membuka lembar semua halaman (hormati role: Kompetisi/Sponsor disembunyikan untuk pemimpin; tutup via backdrop/klik link/Escape). Item nav "Laporan" di sidebar + lembar. Di bawah 768px tiap baris tabel jadi kartu bertumpuk via `data-label` per `<td>` (label di atas nilai, aksi di bawah) — diterapkan ke semua 12 entitas. Form tambah collapsed di balik tombol "Tambah <Entitas>" di header (tetap terbuka saat flash error). Grafik batang anggota per divisi (CSS, biru/abu, tanpa library). Kartu statistik total anggota + proyek aktif + uang. Tabel 5 transaksi terbaru. Placeholder NIM diperbaiki ke M0403251001. Font Google dihapus; memakai stack font sistem agar tampil benar offline. Verifikasi Playwright 390px + 1440px: tanpa overflow horizontal, halaman tak tumpang tindih, semua halaman terjangkau lewat "Lainnya".

## Phase 6 — Halaman laporan
- **DONE**. `src/ReportModel.php` + `src/controllers/ReportController.php` + `templates/reports/index.php`. Rute `GET /reports` (login; pemimpin hanya proyek P01). 7 seksi: (a) member per divisi + peran engineer, (b) proyek per kompetisi + ukuran tim, (c) masuk/keluar/saldo per proyek, (d) total pendanaan per sponsor (masuk saja), (e) riwayat maintenance per fasilitas + jumlah alat (satu baris per fasilitas, tanpa perkalian), (f) KPI per periode (`?periode=`, default terbaru), (g) mentor + mentee. Semua read-only + prepared statement. Angka tiap seksi dicocokkan dengan kueri psql langsung pada seed (divisi, sponsor, maintenance, KPI) dan cocok; pemimpin diverifikasi hanya melihat P01.

## Phase 7 — Sinkronisasi dokumen
- **DONE**. `docs/PRD.md` ditulis ulang sesuai implementasi (PHP native, role ADMIN/PEMIMPIN, fitur yang ada); audit log, manajemen user dari UI, dan export CSV ditandai "Not implemented". `docs/techstack.md`, `docs/api-spec.md`, `docs/dataschema.md` diberi banner catatan desain terarsip (bukan implementasi saat ini). `README.md` diperbarui: rute utama (termasuk `/reports`), halaman laporan, cara menjalankan regresi, ringkasan keamanan.

## Verifikasi akhir
- **DONE** (dengan satu pengecualian di bawah). `docker compose down -v && up --build -d`, migrasi + seed diaplikasikan pada database bersih → app 200, 15 member. `bash qa/regression.sh` dijalankan penuh: **PASS 55 / FAIL 0** (CRUD 12 entitas, kasus constraint, pencarian/paginasi, scope pemimpin, keamanan), sisa DB bersih (15 member / 5 divisi / 5 proyek / 8 transaksi). Keamanan manual PASS: throttle login, halaman 500 bersih saat DB berhenti, apostrof pada confirm(). Hasil tertulis di `qa/REGRESSION.md`.
- **PARTIAL**: `qa/regression.js` disediakan sebagai harness alur UI Playwright tetapi **tidak dijalankan** di lingkungan ini karena runner Playwright Node (`@playwright/test`/paket `playwright`) tidak terpasang dan percobaan memakai sub-agent Playwright gagal (error konfigurasi model). Verifikasi visual/layout justru dijalankan langsung melalui MCP Playwright (screenshot + pengukuran overflow/sheet di 390px dan 1440px, lihat qa/REGRESSION.md). Harness JS siap dipakai bila runner tersedia (`npm i playwright && node qa/regression.js`).

## Catatan perbaikan tak terduga
- `public/.htaccess` sebelumnya tak punya RewriteRule sehingga front controller hanya melayani `/`. Ditambahkan rewrite ke `index.php` (perbaikan melayani semua rute, bukan hanya `/login`).
- Sub-agent orkestrasi (T1/T2/T3/DASH/REPORT/QA) gagal semua karena error konfigurasi model pada runtime agen. Seluruh pekerjaan Step 2 dan QA dikerjakan langsung oleh lead; tidak ada file yang tertinggal/duplikat.
