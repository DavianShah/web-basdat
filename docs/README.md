# IPB Robotic Club — Sistem Informasi

Web app manajemen IPB Robotic Club berbasis Next.js + PostgreSQL.
Proyek akhir mata kuliah Basis Data, berdasarkan Fase 2 (Logical) dan Fase 3 (Physical & Implementation).

## Prasyarat
- Node.js 20+
- pnpm
- Docker

## Setup
```bash
pnpm install
cp .env.example .env
docker compose up -d
pnpm db:migrate
pnpm db:seed
pnpm dev
```

`db:seed` memakai `psql` yang tersedia di PostgreSQL client tools. Akun demo memakai password dari tabel di bawah; ganti kredensial dan `AUTH_SECRET` sebelum penggunaan non-demo. Migration menetapkan constraint database, termasuk trigger subclass disjoint. Jangan gunakan `prisma db push` untuk perubahan schema.

Buka `http://localhost:3000`.

## Akun Demo
| Role | Email | Password |
|---|---|---|
| Admin | admin@robotic.club | admin123 |
| Pengurus | pengurus@robotic.club | pengurus123 |
| Anggota | anggota@robotic.club | anggota123 |

## Dokumentasi
Semua perencanaan ada di folder `docs/`. Quickstart aplikasi tersedia di `README.md` root.

## Struktur Repo
```txt
docs/
  PRD.md
  design.md
  techstack.md
  database.md
  dataschema.md
  userflow.md
  rules.md
  tasks.md
  agent.md
  api-spec.md
prisma/
  schema.prisma
  seed.ts
db/
  seed.sql
src/
  lib/
    db-errors.ts
docker-compose.yml
.env.example
package.json
```