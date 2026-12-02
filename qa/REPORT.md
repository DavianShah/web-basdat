# QA Report — IPB Robotic Club (PHP native + PostgreSQL)

Tanggal: 2026-12-02
Metode: eksekusi nyata — `psql` langsung, `curl` HTTP, Playwright browser MCP.
Sumber kebutuhan: `README.md` (root), `docs/PRD.md`, `docs/rules.md`,
`prisma/migrations/*`, `db/seed.sql`. (Catatan: `docs/` masih memuat rencana
Next.js yang sudah diganti PHP native — checklist mengikuti stack aktual.)

## Ringkasan

| Status | Jumlah |
|--------|--------|
| PASS | 103 |
| FAIL (ditemukan, lalu diperbaiki) | 3 |
| BLOCKED | 4 |
| N-A (di luar scope) | 1 |
| Total item checklist | 108 |

Semua FAIL yang ditemukan sudah **diperbaiki dan diverifikasi ulang** (menjadi
PASS setelah fix). Tidak ada kegagalan tersisa untuk item MVP.

## Bug ditemukan & diperbaiki

| # | Severity | File | Masalah | Perbaikan | Verifikasi |
|---|----------|------|---------|-----------|------------|
| 1 | major | `public/assets/style.css` | Tabel lebar (member, engineer, transaksi, penugasan, KPI, proyek, maintenance, alat, kompetisi) meluber ke halaman pada mobile 375px — scroll horizontal di seluruh halaman. CSS punya `.table-wrap{overflow-x:auto}` tapi tak satu template pun memakainya. | Di `@media (max-width:767px)` tambah `.card{overflow-x:auto}` + `.card .table{min-width:max-content}` → tabel menggulir di dalam kartu. | 375px: semua 13 halaman `docSW==docCW`, `overflow=false` (rendered). |
| 2 | minor | `src/Csrf.php` | POST tanpa/salah token CSRF men-set `http_response_code(419)`; Apache tak mengenal 419 → keluar sebagai **HTTP 500** (menyesatkan). Blokir tetap bekerja. | Ganti ke `403 Forbidden` (semantik benar, dikenali universal). | no-csrf=403, bad-csrf=403, tidak ada baris tercipta. |
| 3 | minor | `src/Controller.php` | Hapus divisi yang masih dipakai member → pesan generik "Terjadi kesalahan saat menyimpan data." (tak ada mapping `fk_member_divisi`). Baris tetap aman (RESTRICT tidak meloloskan penghapusan). | Tambah mapping `fk_member_divisi => 'Divisi masih dipakai oleh member.'` | Hapus D01 → flash "Divisi masih dipakai oleh member.", D01 utuh. |

## Hasil per area

### Database (DB-01..DB-17) — 17/17 PASS
Diverifikasi lewat `psql` langsung, termasuk percobaan INSERT/UPDATE data invalid:
- 14 tabel inti + app_user + audit_log ada; PK tunggal & komposit benar.
- `chk_mentor`, `chk_jenis`, `chk_jumlah` (0 & negatif), `chk_sponsor_out` (sponsor pada 'out'), `chk_nilaikpi` (-1, 101), `chk_periode` ('2026-13','abc'), `uq_kompetisi`, UNIQUE (divisi/sponsor/member.nohp/app_user.email) — semua **menolak** dengan constraint yang benar.
- FK RESTRICT: divisi→member, kompetisi→proyek, proyek→transaksi, sponsor→transaksi menolak delete.
- FK CASCADE: hapus member → kpi/software_engineer/penugasan ikut hilang (0 row); hapus fasilitas → alat & maintenance hilang (0 row) — diuji dalam txn ROLLBACK.
- FK SET NULL: member.nim_mentor, app_user.nim.
- Trigger disjoint `cek_disjoint`: member SE dipaksa jadi EE → "Member ... sudah punya peran lain".
- role CHECK hanya ADMIN/PEMIMPIN (PENGURUS ditolak); password bcrypt `$2a$`.
- 9 index FK/filter ada. Seed lengkap (divisi 5, member 15, kompetisi 5, proyek 5, trx 8, kpi 8, fasilitas 5, alat 5, maintenance 5, app_user 2).

### Auth & RBAC (AUTH-01..06, RBAC-01..03) — 9/9 PASS
- /login 200; login admin & pemimpin → 302 /dashboard; password salah tidak membuat sesi (`/dashboard`→302 login).
- Protected tanpa sesi → 302 /login; logout POST (dengan CSRF) mengakhiri sesi.
- Pemimpin: `/projects` hanya P01; nav kompetisi/sponsor disembunyikan; GET `/competitions` 200 read-only; POST create → **403**, tidak tersimpan.
- Transaksi ke proyek lain (P02) → flash "Anda tidak memiliki akses ke proyek ini.", tidak tersimpan; hapus proyek lain diblokir.

### CSRF & Keamanan (SEC-01..05) — 5/5 PASS
- POST tanpa token & token salah → ditolak (sekarang 403), tidak ada baris tercipta.
- XSS: nama `<script>alert(1)</script>` di-render sebagai `&lt;script&gt;...` (0 tag mentah).
- SQLi: `x'); DROP TABLE divisi;--` → tabel divisi utuh, tidak ada perubahan.
- Pesan error selalu ramah Indonesia, tidak ada SQLSTATE/stack trace.

### CRUD per resource — PASS
Semua create/list/update/delete berfungsi; validasi field wajib, tipe salah,
duplikat, FK violation, PK duplikat, RESTRICT, CASCADE diuji via HTTP + psql.
(Temuan awal "engineer gagal" ternyata bug harness saya: form memakai
`software`/`electrical`/`mechanical`, bukan `se`; dengan nilai benar → berhasil.)

### Business rules & laporan (BIZ-01..06, RPT-01..04) — PASS
- Mentor=self → "Mentor tidak boleh sama dengan member." (tidak tersimpan).
- Sponsor pada 'out', jumlah 0/neg, KPI 150/-1, periode salah, disjoint → ditolak dengan pesan spesifik.
- Dashboard: Total Masuk Rp 62.000.000, Keluar Rp 13.500.000, Saldo Rp 48.500.000 — cocok dengan SUM seed. Setelah tambah trx in 9.999.999 → Masuk jadi Rp 71.999.999 (akurat).
- Maintenance history menampilkan data seed + entri baru.

### Frontend/UI (UI-01..09) — PASS
- 13 halaman list 200 + tabel berisi data nyata; 0 console error di dashboard.
- Create via UI menyimpan & muncul di list (diuji HTTP setara form).
- Delete: `onsubmit="return confirm(...)"` **memunculkan dialog**; dismiss = batal (row tetap), accept = benar-benar terhapus (row hilang). Diuji di browser nyata.
- Navigasi sidebar/tab-bar ke semua resource berfungsi.

### Responsive (RESP-01..04) — PASS setelah fix #1
- Diukur rendered pada CSS viewport 375px: **13/13 halaman tanpa scroll horizontal** (`docSW==docCW`), tabel menggulir di dalam kartu.
- Breakpoint CSS: sidebar muncul ≥768px, tab-bar <768px, sidebar lebar penuh ≥1280px; `.table-wrap` mobile `overflow-x:auto`. Meta viewport benar.
- Screenshot tersimpan di `qa/screenshots/` (dashboard 375/768/1440, members_375_fixed, dan per halaman).

### E2E (E2E-01..05) — PASS
- Alur kompetisi→proyek→transaksi→dashboard memperbarui total dengan benar.
- Divisi→member→engineer(software)→KPI semua tersimpan.
- Fasilitas→alat→maintenance tersimpan & tampil di riwayat.
- Pemimpin terbatas ke P01, POST kompetisi 403.
- Logout → akses protected → 302 /login.

## BLOCKED / N-A (di luar scope stack PHP aktual)
| ID | Alasan |
|----|--------|
| OOS-01 | audit_log: tabel ada, tetapi tidak ada trigger app yang mengisi otomatis tiap create/update/delete. Fitur "Should" di PRD, bukan MVP. |
| OOS-02 | Export CSV laporan (FR-16 "Could") — tidak diimplementasikan. |
| OOS-03 | User management UI — di luar scope PHP aktual (README fokus proyek & keuangan). |
| OOS-04 | Pagination server-side — belum ada; volume data demo kecil sehingga tak menimbulkan error, tetapi item NFR belum terpenuhi. |
| OOS-05 | Vitest/TypeScript/Zod/Next.js — N/A, stack sudah PHP native. |

## Cara mengulang tes
```bash
# 1. Jalankan app + DB
cd /home/davi/web-basdat && docker compose up --build -d
docker exec -i robotic-club-postgres psql -U postgres -d robotic_club < db/seed.sql  # reset state

# 2. DB constraint tests: lihat perintah psql di bagian Database report di atas / qa/RUNBOOK.md
# 3. HTTP tests
bash qa/run-http-tests.sh
# 4. Responsive: buka Playwright MCP, resize ke CSS 375px (setViewportSize 563 karena window DPR),
#    cek document.documentElement.scrollWidth === clientWidth per halaman.
```

## Catatan lingkungan
- Sub-agent paralel gagal berulang karena error upstream API (model routing), sehingga
  pengujian inti dieksekusi langsung oleh lead. Tidak ada test yang di-mark PASS
  hanya dari membaca kode.
- Browser Playwright di sesi ini membatasi lebar window (resize di-scale ~0.667),
  sehingga CSS 375px dicapai dengan `setViewportSize(563×1200)` → innerWidth 375.
