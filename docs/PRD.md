# PRD — Sistem Informasi IPB Robotic Club

Status implementasi: aplikasi web CRUD berbasis **PHP 8.3 native** (tanpa framework) + **PostgreSQL 16**, dijalankan lewat Docker Compose. Dokumen ini disinkronkan dengan yang benar-benar dibangun; fitur yang belum dibuat ditandai "Not implemented".

## 1. Latar Belakang
IPB Robotic Club membutuhkan sistem informasi berbasis web untuk mengelola divisi, anggota, subclass engineer, kompetisi, proyek, penugasan, KPI, sponsor, transaksi keuangan, fasilitas, alat, dan maintenance. Database PostgreSQL sudah dirancang pada Fase 1–3 dengan tabel inti, constraint, index, dan trigger disjoint subclass.

Web app ini menjadi antarmuka operasional untuk CRUD, validasi, dashboard, dan laporan tanpa melanggar aturan database.

## 2. Tujuan Produk
1. Menyediakan CRUD terpusat untuk data organisasi.
2. Menegakkan aturan bisnis dari database melalui UI + validasi server.
3. Menyediakan dashboard ringkas keuangan proyek, anggota, dan status fasilitas.
4. Menyediakan halaman laporan yang menjawab kebutuhan informasi pengurus.
5. Menjadi proyek akhir basis data yang dapat didemokan.

## 3. Persona
| Persona | Kebutuhan |
|---|---|
| ADMIN | Mengelola semua data (12 entitas), laporan menyeluruh |
| PEMIMPIN | Mengelola proyek, transaksi, dan penugasan miliknya; melihat member/KPI/engineer pada proyeknya |

## 4. Scope MVP
### In Scope (dibangun)
- Login/logout berbasis sesi, dua role: ADMIN dan PEMIMPIN.
- Pembatasan cakupan data untuk PEMIMPIN: hanya proyek miliknya (P01); kolom no. HP member disembunyikan.
- Dashboard ringkasan: kartu total anggota, proyek aktif, masuk/keluar/saldo, grafik batang anggota per divisi, 5 transaksi terbaru.
- CRUD divisi, member, subclass engineer (software/electrical/mechanical), kompetisi, proyek, penugasan, KPI, sponsor, transaksi keuangan, fasilitas, alat, maintenance.
- Pemisahan aksi create dan update (POST /<entity> = create, POST /<entity>/update = update).
- UI edit inline per baris, form tambah yang bisa diciutkan, pencarian/filter/paginasi sisi server, tata letak mobile (kartu bertumpuk + lembar navigasi "Lainnya").
- Halaman Laporan dengan 7 seksi.
- Validasi constraint penting: mentor tidak diri sendiri, sponsor hanya pemasukan, jumlah > 0, KPI 0–100, periode YYYY-MM, disjoint subclass.
- Keamanan: prepared statement, token CSRF, cookie httponly/same-site, header keamanan, pembatasan percobaan login.

### Not implemented
- Audit log untuk aksi create/update/delete (tabel `audit_log` ada di skema Fase 3, tetapi tidak dipakai aplikasi).
- Manajemen user (membuat/menghapus akun dari UI); akun hanya lewat seed.
- Export/unduh CSV laporan.
- Notifikasi email/WhatsApp.
- Integrasi pembayaran, import Excel lanjutan, multi-organisasi, aplikasi mobile native.

## 5. Mission Objectives Web
- MO-01: Pengguna dapat login sesuai role (ADMIN atau PEMIMPIN).
- MO-02: Pengurus dapat mengelola master data tanpa melanggar constraint.
- MO-03: Sistem menolak data invalid dengan pesan Indonesia yang jelas.
- MO-04: Pengurus dapat melihat KPI anggota per periode.
- MO-05: Pengurus dapat melihat pemasukan/pengeluaran per proyek.
- MO-06: Pengurus dapat melihat fasilitas, alat, dan riwayat maintenance.
- MO-07: Pengurus dapat melihat laporan ringkasan di halaman /reports.

## 6. Functional Requirements
| ID | Requirement | Status |
|---|---|---|
| FR-01 | Auth login/logout, session, role ADMIN/PEMIMPIN | Implemented |
| FR-02 | Dashboard ringkasan (anggota, proyek, keuangan, grafik, transaksi terbaru) | Implemented |
| FR-03 | CRUD Divisi | Implemented |
| FR-04 | CRUD Member + mentor + divisi (nohp disembunyikan untuk pemimpin) | Implemented |
| FR-05 | CRUD subclass Software/Electrical/Mechanical Engineer | Implemented |
| FR-06 | Validasi disjoint subclass | Implemented |
| FR-07 | CRUD Kompetisi | Implemented |
| FR-08 | CRUD Proyek + relasi kompetisi | Implemented |
| FR-09 | CRUD Penugasan member ke proyek | Implemented |
| FR-10 | CRUD KPI per member/periode | Implemented |
| FR-11 | CRUD Sponsor | Implemented |
| FR-12 | CRUD Transaksi Keuangan + validasi sponsor | Implemented |
| FR-13 | CRUD Fasilitas, Alat, Maintenance | Implemented |
| FR-14 | Laporan 7 seksi di /reports | Implemented |
| FR-15 | Audit log | Not implemented |
| FR-16 | Manajemen user dari UI | Not implemented |
| FR-17 | Export CSV laporan | Not implemented |

## 7. Non-Functional Requirements
- Security: password hash (bcrypt), session aman, RBAC, validasi server-side, prepared statement di semua query.
- Performance: halaman list < 2 detik untuk data demo; paginasi 10 baris per halaman.
- Reliability: constraint DB tidak boleh dimatikan; migrasi SQL diaplikasikan terkontrol.
- Accessibility: label form, kontras cukup, navigasi keyboard.
- Responsive: sidebar di desktop, tab bar + kartu bertumpuk di mobile (<768px).
- Maintainability: PHP native, struktur model/controller per entitas, tanpa framework.

## 8. Success Metrics
- Constraint utama diuji dan ditolak dengan pesan tepat (lihat qa/REGRESSION.md, 55 PASS).
- Semua CRUD MVP berjalan untuk 12 entitas.
- Dashboard dan 7 laporan tampil.
- Tidak ada data invalid yang lolos ke DB.

## 9. Risiko
| Risiko | Mitigasi |
|---|---|
| Data seed bentrok constraint | Seed berurutan sesuai FK |
| Disjoint subclass terlewat di UI | Validasi server + trigger DB |
| Error DB tidak ramah | Mapping SQLSTATE + nama constraint ke pesan UI |
| PEMIMPIN mengakses proyek lain | Cek `Auth::canAccessProject` di tiap aksi |

## 10. Asumsi
- Auth memakai email/password.
- Satu user boleh terhubung ke satu member via `nim`.
- PEMIMPIN terikat satu proyek via kolom `proyek_id`.
- Data awal memakai seed dari laporan Fase 3.
