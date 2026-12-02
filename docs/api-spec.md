# API & Server Actions Spec

> Catatan: dokumen ini adalah catatan desain yang sudah diarsipkan, bukan implementasi saat ini. Aplikasi dibangun dengan PHP 8.3 native + PostgreSQL (lihat README.md dan docs/PRD.md), bukan Next.js/Prisma.

## Pola
- Utama: Next.js Server Actions.
- Route handlers hanya untuk auth, export, health.
- Semua response sukses: `{ ok: true, data }`.
- Semua error: `{ ok: false, message, code? }`.

## Server Actions Utama
| Aksi | Input | Validasi |
|---|---|---|
| createMember | nim, nama, tanggalgabung, nohp, divisi_id, nim_mentor | Zod + FK |
| updateMember | nim, ... | Zod + chk_mentor |
| deleteMember | nim | role + FK cascade |
| createEngineer | type, nim, keahlian | disjoint |
| createKompetisi | id, nama, tanggal | unique |
| createProyek | id, nama, kompetisi_id | FK |
| createPenugasan | nim, proyek_id, role, tanggal | PK unik |
| createKPI | nim, periode, nilaikpi | 0–100, YYYY-MM |
| createTransaksi | id, jenis, jumlah, tanggal, proyek_id, sponsor_id | sponsor in/out, jumlah >0 |
| createMaintenance | fasilitas_id, tanggal, keterangan | PK unik |

## Route Handlers
| Method | Route | Fungsi |
|---|---|---|
| GET | `/api/health` | health check |
| GET | `/api/reports/kpi?periode=` | export/view KPI |
| GET | `/api/reports/finance?proyek_id=` | export/view finance |
| POST | `/api/auth/[...nextauth]` | Auth.js |

## Error Mapping
Gunakan `src/lib/db-errors.ts`.