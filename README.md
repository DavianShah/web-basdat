# IPB Robotic Club — Sistem Informasi

Aplikasi web manajemen **proyek & keuangan** IPB Robotic Club, dibangun dengan **PHP native** dan **PostgreSQL** untuk tugas akhir mata kuliah Basis Data.

Proses bisnis utama: **manajemen proyek dan pembiayaannya** — mencakup CRUD entitas **Proyek**, **Transaksi** (masuk/keluar), serta master data pendukung dan halaman **Laporan**.

## Arsitektur & Stack

- Bahasa: **PHP 8.3** (native, tanpa framework)
- DBMS: **PostgreSQL 16** (mengikuti desain Fase 3)
- Akses DB: PDO + prepared statement (anti SQL injection)
- Frontend: HTML + CSS statis (tanpa framework JS)
- Aplikasi & DB dijalankan lewat Docker Compose

## Menjalankan

Prasyarat: Docker + Docker Compose.

```bash
docker compose up --build -d
# Jika database belum berisi skema/data Fase 3:
docker exec -i robotic-club-postgres psql -U postgres -d robotic_club < prisma/migrations/202611280001_init/migration.sql
docker exec -i robotic-club-postgres psql -U postgres -d robotic_club < prisma/migrations/202612010001_pemimpin/migration.sql
docker exec -i robotic-club-postgres psql -U postgres -d robotic_club < db/seed.sql
```

Buka `http://localhost:8000`. Port 5433 (host) dipakai Postgres agar tidak bentrok dengan instance lokal.

## Akun Demo

| Role | Email | Kata Sandi | Cakupan |
| --- | --- | --- | --- |
| Admin | admin@robotic.club | admin123 | Semua proyek & transaksi, kelola kompetisi & sponsor |
| Pemimpin Proyek | pemimpin@robotic.club | pemimpin123 | Hanya proyek & transaksi miliknya (P01); kompetisi/sponsor read-only |

Ganti kata sandi demo sebelum penggunaan nyata.

## Database

Menggunakan skema dan tabel Fase 3 tanpa perubahan fungsional, kecuali satu modifikasi tercatat pada `prisma/migrations/202612010001_pemimpin/migration.sql`: role `app_user` menjadi `ADMIN`/`PEMIMPIN` dan kolom `proyek_id` untuk membatasi akses pemimpin proyek pada proyek miliknya.

Konstraint DB Fase 3 tetap jadi sumber kebenaran: `chk_jenis`, `chk_jumlah`, `chk_sponsor_out`, `uq_kompetisi`, serta FK RESTRICT (proyek↔transaksi, kompetisi↔proyek). Pesan error aplikasi dipetakan dari nama constraint ini.

## Struktur

- `public/` — front controller (`index.php`) + aset CSS + `.htaccess` (rewrite ke front controller, matikan display_errors)
- `src/` — kelas inti (Database, Env, Auth, Csrf, Controller, Paginator) + model + controller tiap entitas
- `templates/` — view HTML (layout, login, dashboard, laporan, tiap entitas)
- `db/seed.sql` — data demo Fase 3
- `prisma/migrations/` — SQL migration Fase 3 (diaplikasikan manual via psql)
- `qa/` — skrip regresi + hasil uji

## Rute Utama

Semua rute GET memerlukan login; aksi perubahan data lewat POST dengan token CSRF.

- `GET /` dan `GET /dashboard` — ringkasan anggota, proyek, keuangan, grafik, transaksi terbaru
- `GET /reports` — halaman Laporan (7 seksi; pemimpin hanya melihat proyek miliknya)
- `GET|POST /<entity>` — daftar dan create; entitas: `divisions`, `members`, `engineers`, `kpi`, `projects`, `assignments`, `competitions`, `sponsors`, `transactions`, `facilities`, `tools`, `maintenance`
- `POST /<entity>/update` — update satu baris (create dan update dipisah; create menolak kode duplikat)
- `POST /<entity>/delete` — hapus baris

Akses pemimpin proyek dibatasi pada proyek miliknya (P01): member/KPI/engineer hanya yang punya penugasan di proyek tersebut, kolom no. HP member disembunyikan, dan transaksi/laporan hanya proyeknya.

## Regresi

```bash
# Fungsional lengkap (55 cek: CRUD 12 entitas, constraint, pencarian/paginasi, scope pemimpin, keamanan)
bash qa/regression.sh
# Hasil rinci ada di qa/REGRESSION.md

# Regresi UI Playwright (butuh paket playwright terpasang)
npm i playwright && npx playwright install chromium
node qa/regression.js
```

## Keamanan

- Password di-hash bcrypt; session cookie `HttpOnly`, `SameSite=Lax`, `Secure` saat HTTPS.
- Header `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Referrer-Policy: same-origin`.
- Pembatasan percobaan login: 5 gagal dalam 10 menit mengunci sesi 3 menit.
- Error ditampilkan sebagai halaman 500 polos tanpa detail internal; error PHP dicatat ke log.

## Aturan Bisnis

- Transaksi hanya berjenis **masuk** atau **keluar** (`chk_jenis`)
- Jumlah transaksi harus > 0 (`chk_jumlah`)
- **Sponsor hanya boleh diisi untuk transaksi masuk** (`chk_sponsor_out`)
- Kompetisi unik berdasarkan nama + tanggal (`uq_kompetisi`)
- Proyek tidak dapat dihapus jika masih memiliki transaksi (FK RESTRICT)
- Semua form POST dilindungi token CSRF; akses tanpa login diarahkan ke `/login`
