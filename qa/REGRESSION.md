# Hasil Regresi — IPB Robotic Club (branch fix/review-round1)

Dijalankan pada database bersih (reseed `db/seed.sql`) setelah Phase 5 & 6.

## Ringkasan

- **Fungsional penuh: PASS 55 / FAIL 0** via `qa/regression.sh` (curl + psql).
- **Keamanan tambahan (manual): PASS** — login throttle, halaman 500 bersih saat DB berhenti, apostrof pada confirm().
- **UI Playwright** (`qa/regression.js`): disediakan sebagai harness alur UI, tetapi **tidak dijalankan** di lingkungan ini karena runner Playwright Node (`@playwright/test`/paket `playwright`) tidak terpasang. Verifikasi visual/layout dijalankan langsung lewat MCP Playwright (lihat di bawah). Alasan tertulis di FIXLOG.md.

## Cakupan `qa/regression.sh` (55 PASS)

- CRUD create/update/delete untuk 12 entitas (divisi, member, kompetisi, proyek, transaksi, sponsor, fasilitas, alat, maintenance, kpi, penugasan, engineer) — memakai prefix `QA`; semua baris uji dihapus di akhir, sisa DB = 15 member / 5 divisi / 5 proyek / 8 transaksi (bersih).
- Kasus constraint: mentor = diri sendiri, sponsor pada transaksi keluar, jumlah <= 0, KPI 120, KPI periode 2026-13, kode duplikat divisi, hapus divisi berisi member, hapus proyek berisi transaksi, duplikat NIM member. Semua menampilkan pesan Indonesia spesifik dan menolak perubahan.
- Pencarian/filter/paginasi: members halaman 1 = 10, halaman 2 = 5, filter `peran=software` = 5, cari `q=Bayu`, transaksi filter `jenis=in` = 5.
- Laporan admin render.
- Scope pemimpin: nohp tersembunyi, hanya P01 di transaksi, gagal mengubah transaksi P02 (T003 tetap 12.000.000), laporan hanya P01, KPI hanya anggota P01.
- Keamanan: X-Frame-Options DENY, nosniff, Referrer-Policy, cookie HttpOnly, POST tanpa CSRF ditolak 403, injeksi di parameter pencarian/filter aman (member tetap 15, prepared statement).

## Keamanan manual tambahan

| Uji | Hasil |
| --- | --- |
| Login throttle | 5 gagal lalu percobaan ke-6: "Terlalu banyak percobaan masuk. Coba lagi dalam beberapa menit." |
| DB berhenti | POST login saat postgres berhenti: status 500, teks "Terjadi kesalahan pada server. Silakan coba lagi nanti.", 0 kecocokan kata `postgres`/`robotic_club`/`password`/IP/host. DB kembali normal setelah di-start. |
| Apostrof pada confirm() | member bernama `O'Brien "Test"`: dialog dirender `confirm("Hapus member O'Brien \"Test\" (OBRIEN00002)?")` (json_encode + htmlspecialchars), tidak merusak JS. |

## Verifikasi layout via MCP Playwright

| Viewport | Halaman | Hasil |
| --- | --- | --- |
| 390px | divisions, transactions, reports | tanpa overflow horizontal (scrollWidth == clientWidth), sel tabel jadi kartu bertumpuk dengan label, form tambah collapsed, tab "Lainnya" tampil |
| 390px | lembar "Lainnya" | 14 link untuk admin (termasuk Laporan), 12 link untuk pemimpin (Kompetisi/Sponsor disembunyikan); tutup via backdrop/Escape/link |
| 1440px | divisions | sidebar tampil, tab bar hilang, tanpa label kartu, tanpa overflow |
| 1440px | dashboard admin & pemimpin | kartu statistik + grafik batang + transaksi terbaru; anggota 15/proyek 5/masuk 62jt/keluar 13,5jt cocok psql; pemimpin 3 anggota/1 proyek/hanya P01 |
| 1440px | laporan admin & pemimpin | 7 seksi tampil, angka cocok psql; pemimpin hanya data P01 |

## Cara menjalankan

```bash
# Fungsional lengkap (curl + psql):
bash qa/regression.sh
# (script melakukan reseed tidak otomatis; reseed manual bila perlu:
#  docker exec -i robotic-club-postgres psql -U postgres -d robotic_club < db/seed.sql)

# UI Playwright (butuh paket playwright terpasang):
#   npm i playwright && npx playwright install chromium
node qa/regression.js
```
