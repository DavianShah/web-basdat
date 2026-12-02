# Data Schema & Relasi

> Catatan: dokumen ini adalah catatan desain yang sudah diarsipkan. Skema database implementasi ada di `prisma/migrations/` dan diterapkan manual via psql (lihat README.md).

## ERD Ringkas
```mermaid
erDiagram
  DIVISI ||--o{ MEMBER : memiliki
  MEMBER ||--o{ MEMBER : mentor
  MEMBER ||--o{ SOFTWARE_ENGINEER : subclass
  MEMBER ||--o{ ELECTRICAL_ENGINEER : subclass
  MEMBER ||--o{ MECHANICAL_ENGINEER : subclass
  KOMPETISI ||--o{ PROYEK : memiliki
  MEMBER ||--o{ PENUGASAN : ditugaskan
  PROYEK ||--o{ PENUGASAN : berisi
  MEMBER ||--o{ KPI : punya
  PROYEK ||--o{ TRANSAKSI_KEUANGAN : memiliki
  SPONSOR ||--o{ TRANSAKSI_KEUANGAN : mendanai
  FASILITAS ||--o{ ALAT : berisi
  FASILITAS ||--o{ MAINTENANCE : dirawat
```

## Entitas Inti
| Entitas | PK | Relasi penting |
|---|---|---|
| DIVISI | divisi_id | 1:N MEMBER |
| MEMBER | nim | self FK nim_mentor, 1:N subclass, 1:N penugasan, 1:N KPI |
| SOFTWARE_ENGINEER | nim | subclass MEMBER |
| ELECTRICAL_ENGINEER | nim | subclass MEMBER |
| MECHANICAL_ENGINEER | nim | subclass MEMBER |
| KOMPETISI | kompetisi_id | 1:N PROYEK |
| PROYEK | proyek_id | FK kompetisi, 1:N penugasan, 1:N transaksi |
| PENUGASAN | (nim, proyek_id) | M:N MEMBER–PROYEK |
| KPI | (nim, periode) | entitas lemah MEMBER |
| SPONSOR | sponsor_id | 1:N transaksi |
| TRANSAKSI_KEUANGAN | transaksi_id | FK proyek, sponsor |
| FASILITAS | fasilitas_id | 1:N alat, 1:N maintenance |
| ALAT | alat_id | FK fasilitas |
| MAINTENANCE | (fasilitas_id, tanggalmaintenance) | entitas lemah FASILITAS |

## Mapping Prisma
- Gunakan `@@map("nama_tabel")`.
- Gunakan `@map("nama_kolom")`.
- `CHAR(n)` → `@db.Char(n)`.
- `VARCHAR(n)` → `@db.VarChar(n)`.
- `DECIMAL(p,s)` → `@db.Decimal(p,s)`.
- `DATE` → `@db.Date`.
- `TIMESTAMPTZ` → `@db.Timestamptz`.
- Enum role app disimpan sebagai `String` + CHECK, bukan Prisma enum, agar sesuai DB.
