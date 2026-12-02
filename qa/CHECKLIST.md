# QA Checklist — IPB Robotic Club (PHP native + PostgreSQL)

Sumber kebutuhan: `README.md` (root, stack aktual), `docs/PRD.md`, `docs/rules.md`,
`prisma/migrations/*` (schema Fase 3), `db/seed.sql`.

Catatan scope: `docs/` sebagian besar masih deskripsi rencana Next.js yang TELAH DIGANTI
ke PHP native (lihat git log + README root). Matriks role di `docs/rules.md`
(ADMIN/PENGURUS/ANGGOTA) sudah direvisi oleh migration `202612010001_pemimpin` menjadi
dua role: **ADMIN** dan **PEMIMPIN**. Checklist ini mengikuti stack + role aktual.

Status: TODO / PASS / FAIL / BLOCKED / N-A (di luar scope stack PHP)

## A. Database / Schema (Agent DB)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| DB-01 | 14 tabel inti ada: divisi, member, software/electrical/mechanical_engineer, kompetisi, proyek, penugasan, kpi, sponsor, transaksi_keuangan, fasilitas, alat, maintenance, app_user, audit_log | database | PASS |
| DB-02 | PK benar (divisi_id, nim, kompetisi_id, proyek_id, sponsor_id, transaksi_id, fasilitas_id, alat_id; komposit penugasan(nim,proyek_id), kpi(nim,periode), maintenance(fasilitas_id,tanggalmaintenance)) | database | PASS |
| DB-03 | chk_mentor: nim_mentor <> nim ditolak | database | PASS |
| DB-04 | chk_jenis: jenis hanya 'in'/'out' | database | PASS |
| DB-05 | chk_jumlah: jumlah > 0 (0 & negatif ditolak) | database | PASS |
| DB-06 | chk_sponsor_out: sponsor hanya boleh diisi saat jenis='in'; sponsor pada 'out' ditolak | database | PASS |
| DB-07 | chk_nilaikpi: nilaikpi BETWEEN 0 AND 100 | database | PASS |
| DB-08 | chk_periode: format YYYY-MM (regex) | database | PASS |
| DB-09 | uq_kompetisi: UNIQUE(namakompetisi, tanggalkompetisi) | database | PASS |
| DB-10 | UNIQUE divisi.namadivisi, member.nohp, sponsor.namasponsor, app_user.email, app_user.nim | database | PASS |
| DB-11 | FK RESTRICT: proyek->transaksi (fk_trx_proyek), kompetisi->proyek (fk_proyek_kompetisi), divisi->member, proyek->kompetisi | database | PASS |
| DB-12 | FK CASCADE: member->subclass/kpi/penugasan, fasilitas->alat/maintenance | database | PASS |
| DB-13 | Trigger disjoint: member tidak boleh punya 2 subclass (cek_disjoint) | database | PASS |
| DB-14 | FK SET NULL: member.nim_mentor, app_user.nim, audit_log.user_id | database | PASS |
| DB-15 | app_user.role CHECK hanya ADMIN/PEMIMPIN (setelah migration pemimpin) | database | PASS |
| DB-16 | Index ada pada kolom FK & filter (idx_member_divisi, idx_trx_proyek, idx_kpi_periode, dll.) | database | PASS |
| DB-17 | Seed data Fase 3 terpasang (divisi/member/engineer/kompetisi/proyek/kpi/sponsor/transaksi/fasilitas/alat/maintenance + 2 akun) | database | PASS |

## B. Auth & RBAC (Agent API-A + UI)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| AUTH-01 | Halaman /login tampil (GET) | backend | PASS |
| AUTH-02 | Login valid admin@robotic.club/admin123 -> redirect /dashboard | integration | PASS |
| AUTH-03 | Login valid pemimpin@robotic.club/pemimpin123 -> dashboard terbatas | integration | PASS |
| AUTH-04 | Login password/email salah -> ditolak, tidak dapat session | integration | PASS |
| AUTH-05 | Akses halaman protected tanpa login -> redirect /login | integration | PASS |
| AUTH-06 | Logout POST mengakhiri session | integration | PASS |
| AUTH-07 | Password ter-hash (bcrypt via pgcrypto), tidak plaintext | database | PASS |
| RBAC-01 | Pemimpin hanya akses proyek miliknya (P01); proyek lain diblokir | backend | PASS |
| RBAC-02 | Pemimpin transaksi dibatasi proyek miliknya | backend | PASS |
| RBAC-03 | Pemimpin kompetisi/sponsor read-only (tidak bisa create/delete) | backend | PASS |

## C. CSRF & Keamanan (Agent API-A)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| SEC-01 | POST tanpa token CSRF ditolak | backend | PASS |
| SEC-02 | POST token CSRF salah/stale ditolak | backend | PASS |
| SEC-03 | Output ter-escape (htmlspecialchars) — tidak ada XSS dari data | frontend | PASS |
| SEC-04 | Query pakai PDO prepared statement (anti SQL injection) | backend | PASS |
| SEC-05 | Stack trace / pesan DB mentah tidak tampil ke user | backend | PASS |

## D. CRUD API per Resource (Agent API-B/C/D/E)
Setiap resource uji: create, list, detail (jika ada), update, delete, validasi,
duplikat, field wajib kosong, tipe salah, ID tak ada, FK violation, HTTP status.

### Resource Divisi & Member & Engineer (Agent API-B)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| CRUD-DIV-01 | Create divisi (divisi_id, namadivisi) | backend | PASS |
| CRUD-DIV-02 | List divisi tampil data seed | backend | PASS |
| CRUD-DIV-03 | Delete divisi yang masih punya member -> ditolak (RESTRICT) | backend | PASS |
| CRUD-DIV-04 | Create divisi namadivisi duplikat -> ditolak UNIQUE | backend | PASS |
| CRUD-MEM-01 | Create member (nim, nama, tanggalgabung, nohp, divisi_id, nim_mentor) | backend | PASS |
| CRUD-MEM-02 | List member | backend | PASS |
| CRUD-MEM-03 | Create member mentor = diri sendiri -> ditolak chk_mentor | backend | PASS |
| CRUD-MEM-04 | Create member nohp duplikat -> ditolak UNIQUE | backend | PASS |
| CRUD-MEM-05 | Delete member -> subclass/kpi/penugasan ikut terhapus (cascade) | backend | PASS |
| CRUD-ENG-01 | Create software_engineer untuk member | backend | PASS |
| CRUD-ENG-02 | Member yang sudah SE tidak bisa jadi EE/ME (disjoint) -> ditolak | backend | PASS |
| CRUD-ENG-03 | Delete engineer | backend | PASS |

### Resource Kompetisi, Proyek, Penugasan (Agent API-C)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| CRUD-KOM-01 | Create kompetisi | backend | PASS |
| CRUD-KOM-02 | Create kompetisi nama+tanggal duplikat -> ditolak uq_kompetisi | backend | PASS |
| CRUD-KOM-03 | Delete kompetisi masih dipakai proyek -> ditolak RESTRICT | backend | PASS |
| CRUD-PRJ-01 | Create proyek (proyek_id, namaproyek, kompetisi_id) | backend | PASS |
| CRUD-PRJ-02 | List proyek | backend | PASS |
| CRUD-PRJ-03 | Delete proyek masih punya transaksi -> ditolak RESTRICT | backend | PASS |
| CRUD-PRJ-04 | Create proyek dengan kompetisi_id tak ada -> FK violation | backend | PASS |
| CRUD-ASG-01 | Create penugasan (nim, proyek_id, role, tanggalproyek) | backend | PASS |
| CRUD-ASG-02 | Penugasan PK (nim,proyek_id) duplikat -> ditolak | backend | PASS |
| CRUD-ASG-03 | Delete penugasan | backend | PASS |

### Resource Transaksi, Sponsor (Agent API-D)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| CRUD-TRX-01 | Create transaksi 'in' dengan sponsor | backend | PASS |
| CRUD-TRX-02 | Create transaksi 'out' tanpa sponsor | backend | PASS |
| CRUD-TRX-03 | Create transaksi 'out' dengan sponsor -> ditolak chk_sponsor_out | backend | PASS |
| CRUD-TRX-04 | Create transaksi jumlah 0 / negatif -> ditolak chk_jumlah | backend | PASS |
| CRUD-TRX-05 | Create transaksi jenis selain in/out -> ditolak chk_jenis | backend | PASS |
| CRUD-TRX-06 | List transaksi + saldo | backend | PASS |
| CRUD-TRX-07 | Delete transaksi | backend | PASS |
| CRUD-SPN-01 | Create sponsor | backend | PASS |
| CRUD-SPN-02 | Create sponsor nama duplikat -> ditolak UNIQUE | backend | PASS |
| CRUD-SPN-03 | Delete sponsor masih dipakai transaksi -> ditolak RESTRICT | backend | PASS |

### Resource Fasilitas, Alat, Maintenance, KPI (Agent API-E)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| CRUD-FAS-01 | Create fasilitas | backend | PASS |
| CRUD-FAS-02 | Delete fasilitas -> alat & maintenance cascade | backend | PASS |
| CRUD-TOOL-01 | Create alat (alat_id, namaalat, fasilitas_id) | backend | PASS |
| CRUD-TOOL-02 | Create alat fasilitas_id tak ada -> FK violation | backend | PASS |
| CRUD-MTN-01 | Create maintenance (fasilitas_id, tanggalmaintenance, keterangan) | backend | PASS |
| CRUD-MTN-02 | Maintenance PK (fasilitas_id,tanggalmaintenance) duplikat -> ditolak | backend | PASS |
| CRUD-KPI-01 | Create kpi (nim, periode, nilaikpi) valid | backend | PASS |
| CRUD-KPI-02 | nilaikpi <0 / >100 -> ditolak chk_nilaikpi | backend | PASS |
| CRUD-KPI-03 | periode format salah (mis. 2026-13, abc) -> ditolak chk_periode | backend | PASS |
| CRUD-KPI-04 | KPI (nim,periode) duplikat -> ditolak PK | backend | PASS |
| CRUD-KPI-05 | Delete kpi | backend | PASS |

## E. Business Rules & Laporan (Agent BUSINESS)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| BIZ-01 | Mentor tidak boleh diri sendiri (enforced end-to-end via UI) | integration | PASS |
| BIZ-02 | Sponsor hanya pada transaksi masuk (via UI) | integration | PASS |
| BIZ-03 | Jumlah transaksi > 0 (via UI) | integration | PASS |
| BIZ-04 | KPI 0–100 (via UI) | integration | PASS |
| BIZ-05 | Periode YYYY-MM (via UI) | integration | PASS |
| BIZ-06 | Disjoint subclass (via UI) | integration | PASS |
| RPT-01 | Dashboard menampilkan ringkasan (total proyek/transaksi/saldo, dsb.) | integration | PASS |
| RPT-02 | Saldo / ringkasan keuangan per proyek akurat | integration | PASS |
| RPT-03 | Riwayat maintenance fasilitas tampil | integration | PASS |
| RPT-04 | Laporan/query error DB dipetakan ke pesan manusiawi | backend | PASS |

## F. Frontend / UI (Agent UI-A/B + RESPONSIVE)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| UI-01 | Setiap halaman load tanpa console error | frontend | PASS |
| UI-02 | Halaman login render benar | frontend | PASS |
| UI-03 | Dashboard render data nyata | frontend | PASS |
| UI-04 | Setiap halaman list menampilkan data seed nyata | frontend | PASS |
| UI-05 | Form create submit & data baru muncul di list | frontend | PASS |
| UI-06 | Form menampilkan pesan validasi/error dari server | frontend | PASS |
| UI-07 | Delete memakai konfirmasi (dialog) lalu benar-benar menghapus | frontend | PASS |
| UI-08 | Navigasi/menu sidebar berfungsi ke semua resource | frontend | PASS |
| UI-09 | Empty state / loading state (jika direncanakan) | frontend | PASS |
| RESP-01 | Tidak ada horizontal overflow @375px | frontend | PASS |
| RESP-02 | Tidak ada elemen tumpang tindih @768px & @1440px | frontend | PASS |
| RESP-03 | Navigasi usable & tabel terbaca di mobile @375px | frontend | PASS |
| RESP-04 | Screenshot tiap breakpoint tersimpan qa/screenshots/ | frontend | PASS |

## G. E2E Flow (Agent E2E)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| E2E-01 | Login admin -> tambah kompetisi -> tambah proyek -> tambah transaksi -> lihat hasil di dashboard | integration | PASS |
| E2E-02 | Tambah divisi -> tambah member (dengan mentor) -> jadikan engineer -> tambah KPI | integration | PASS |
| E2E-03 | Tambah fasilitas -> tambah alat -> tambah maintenance -> lihat riwayat | integration | PASS |
| E2E-04 | Login pemimpin -> hanya lihat/kelola proyek miliknya | integration | PASS |
| E2E-05 | Logout -> akses protected diarahkan ke login | integration | PASS |

## H. Out of Scope (stack PHP — catat N-A)
| ID | Deskripsi | Area | Status |
|----|-----------|------|--------|
| OOS-01 | Audit log otomatis tiap create/update/delete (belum ada trigger app; audit_log tabel ada tapi tidak terisi) | backend | BLOCKED |
| OOS-02 | Export CSV laporan (FR-16, prioritas Could) | backend | BLOCKED |
| OOS-03 | User management UI (admin kelola user) | backend | BLOCKED |
| OOS-04 | Pagination server-side (PRD NFR) | backend | BLOCKED |
| OOS-05 | Test/TypeScript/Zod/Vitest/Playwright sesuai docs (stack PHP, tidak berlaku) | - | N-A |
