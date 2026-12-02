# Task Backlog

> Aturan tugas akhir diperbarui: aplikasi harus **PHP** (native boleh), DBMS mengikuti Fase 3
> (PostgreSQL), dan fokus pada **1 proses bisnis**. Versi Next.js/TypeScript sebelumnya diganti
> total menjadi PHP native. Proses bisnis terpilih: **manajemen proyek dan keuangan**.

## Milestone 0 — Setup
- [x] Inisialisasi PHP 8.3 (native) + PostgreSQL 16 via Docker Compose.
- [x] Gunakan skema/tabel Fase 3 (SQL migration + seed) tanpa perubahan fungsional.
- [x] Modifikasi `app_user`: role `ADMIN`/`PEMIMPIN` + kolom `proyek_id` (scoping pemimpin).
- [x] Struktur aplikasi: front controller, kelas inti, model, controller, template.
- [x] Seed data demo Fase 3.

## Milestone 1 — Auth
- [x] Halaman login.
- [x] Sesi berbasis session PHP + `password_verify` (bcrypt).
- [x] Guard akses: tanpa login → `/login`; role menentukan cakupan data.
- [x] Perlindungan CSRF pada seluruh form POST.

## Milestone 2 — CRUD Proses Bisnis (Proyek + Keuangan)
- [x] CRUD Proyek (dengan relasi kompetisi).
- [x] CRUD Transaksi Keuangan (masuk/keluar, relasi proyek & sponsor).
- [x] CRUD Kompetisi (master data, admin only).
- [x] CRUD Sponsor (master data, admin only).
- [x] Dashboard ringkasan keuangan (masuk/keluar/saldo).

## Definition of Done
- [x] `php -l` lulus untuk seluruh file PHP.
- [x] Constraint DB diuji: `chk_sponsor_out`, `chk_jumlah`, `chk_jenis`, `uq_kompetisi`, FK RESTRICT.
- [x] Role guard aktif (admin vs pemimpin proyek).
- [x] Validasi sisi server pada setiap aksi CRUD.
- [x] Prepared statement untuk seluruh query (anti SQL injection).

## Catatan Scope
Sesuai aturan baru, hanya proses bisnis proyek & keuangan yang di-CRUD-kan. Fitur di luar scope
(divisi, member, engineer, penugasan, KPI, fasilitas) dan laporan/grafik lanjutan tidak dibuat.
