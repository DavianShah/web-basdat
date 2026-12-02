# Tech Stack

> Catatan: dokumen ini adalah catatan desain yang sudah diarsipkan, bukan implementasi saat ini. Aplikasi dibangun dengan PHP 8.3 native + PostgreSQL (lihat README.md dan docs/PRD.md), bukan Next.js/Prisma.

## Core
| Layer | Teknologi | Alasan |
|---|---|---|
| Framework | Next.js 15 App Router | Fullstack React, server actions, routing |
| Language | TypeScript strict | Type safety |
| UI | Tailwind CSS + shadcn/ui | Cepat, konsisten, accessible |
| Icons | Lucide React | Ringan |
| Form | React Hook Form + Zod | Validasi client/server |
| Table | TanStack Table | Sorting/filtering/pagination |
| Chart | Recharts | Dashboard KPI/keuangan |
| Toast | Sonner | Feedback |
| Date | date-fns | Format tanggal |
| Auth | Auth.js v5 | Session + RBAC |
| ORM | Prisma 6 | CRUD type-safe |
| DB | PostgreSQL 16 | Sesuai laporan, CHECK, FK, trigger |
| Validation | Zod | Schema validasi |
| Testing | Vitest + Testing Library + Playwright | Unit/integration/e2e |
| Lint | ESLint + Prettier | Konsistensi |
| Package manager | pnpm | Cepat, lockfile stabil |
| Container | Docker Compose | PostgreSQL lokal |

## Prinsip Database
- PostgreSQL adalah source of truth.
- Semua CHECK, FK action, index, trigger ditulis di raw SQL migration.
- Prisma schema harus mirror DDL; jangan pakai `prisma db push` untuk produksi.
- Gunakan `prisma migrate dev` + migration SQL manual.
- Jangan rename kolom DB tanpa migration.
- Nama DB snake_case; TypeScript camelCase via mapping.

## Environment
```env
DATABASE_URL="postgresql://postgres:postgres@localhost:5432/robotic_club?schema=public"
AUTH_SECRET="ganti-dengan-secret-panjang"
AUTH_URL="http://localhost:3000"
```

## Commands
```bash
pnpm install
pnpm dev
pnpm lint
pnpm typecheck
pnpm test
pnpm test:e2e
pnpm build
pnpm db:migrate
pnpm db:seed
pnpm db:studio
```