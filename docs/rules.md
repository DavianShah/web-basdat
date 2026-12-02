# Business Rules & Validation

## 1. Aturan Database
| Aturan | Implementasi |
|---|---|
| Mentor tidak boleh diri sendiri | `chk_mentor` |
| Mentor boleh null | FK nullable |
| Sponsor hanya pada transaksi `in` | `chk_sponsor_out` |
| Jumlah transaksi > 0 | `chk_jumlah` |
| Jenis transaksi hanya in/out | `chk_jenis` |
| KPI 0–100 | `chk_nilaikpi` |
| Periode YYYY-MM | `chk_periode` |
| Subclass disjoint | trigger `cek_disjoint` |
| Kompetisi unik nama+tanggal | `uq_kompetisi` |
| Divisi tidak bisa dihapus jika ada member | `ON DELETE RESTRICT` |
| Proyek tidak bisa dihapus jika ada transaksi | `ON DELETE RESTRICT` |
| Fasilitas hapus → alat & maintenance cascade | `ON DELETE CASCADE` |
| Member hapus → subclass & KPI cascade | `ON DELETE CASCADE` |

## 2. Aturan Aplikasi
- Semua input divalidasi Zod di client dan server.
- Server action wajib cek session + role.
- `ADMIN`: semua akses.
- `PENGURUS`: CRUD operasional, tidak bisa kelola user.
- `ANGGOTA`: read-only data sendiri; tidak bisa akses keuangan.
- Hapus data wajib confirm dialog.
- Semua create/update/delete penting masuk `audit_log`.
- Jangan tampilkan stack trace DB ke user.
- Map error constraint ke pesan manusiawi.

## 3. Error Mapping
| Constraint | Pesan UI |
|---|---|
| `chk_mentor` | Mentor tidak boleh diri sendiri. |
| `chk_sponsor_out` | Sponsor hanya boleh diisi untuk pemasukan. |
| `chk_jumlah` | Jumlah harus lebih dari 0. |
| `chk_nilaikpi` | Nilai KPI harus 0–100. |
| `chk_periode` | Format periode harus YYYY-MM. |
| `cek_disjoint` | Member sudah memiliki peran engineer lain. |
| `uq_kompetisi` | Kompetisi dengan nama dan tanggal sama sudah ada. |
| FK violation | Data masih dipakai / relasi tidak valid. |

## 4. Role Matrix
| Fitur | ADMIN | PENGURUS | ANGGOTA |
|---|---|---|---|
| Dashboard global | ✅ | ✅ | ❌ |
| Dashboard pribadi | ✅ | ✅ | ✅ |
| CRUD member | ✅ | ✅ | ❌ |
| CRUD subclass | ✅ | ✅ | ❌ |
| CRUD proyek | ✅ | ✅ | ❌ |
| CRUD KPI | ✅ | ✅ | ❌ |
| CRUD keuangan | ✅ | ✅ | ❌ |
| CRUD fasilitas | ✅ | ✅ | ❌ |
| Laporan | ✅ | ✅ | ❌ |
| User management | ✅ | ❌ | ❌ |
| Audit log | ✅ | ❌ | ❌ |