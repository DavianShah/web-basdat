# Agent Instructions

## Tujuan
Bangun web app Sistem Informasi IPB Robotic Club sesuai docs di folder `docs/`. Dokumen `PRD.md`, `database.md`, `rules.md`, dan `tasks.md` adalah source of truth.

## Aturan Wajib
1. Baca `docs/` sebelum coding.
2. Jangan ubah schema DB tanpa migration baru.
3. Semua CHECK, FK action, index, trigger harus ada di SQL migration.
4. Jangan pakai `prisma db push` untuk perubahan final.
5. Semua server action wajib cek session + role.
6. Semua input wajib divalidasi Zod di server.
7. Map error constraint PostgreSQL ke pesan UI.
8. Jangan commit secret.
9. Gunakan `pnpm`.
10. Ikuti urutan milestone di `tasks.md`.

## Konvensi
- TypeScript strict.
- Nama file: kebab-case.
- Komponen: PascalCase.
- DB: snake_case.
- Server action di `src/app/**/actions.ts` atau `src/server/actions`.
- Query di `src/server/queries`.
- Validasi di `src/lib/validations`.
- Error mapping di `src/lib/db-errors.ts`.
- UI reusable di `src/components`.
- Jangan taruh logic bisnis di komponen presentational.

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
```

## Urutan Kerja
1. Setup repo + DB + auth.
2. Master data.
3. Proyek & penugasan.
4. KPI.
5. Keuangan.
6. Fasilitas.
7. Dashboard & laporan.
8. Test & deploy.

## Definition of Done per Task
- Fitur berjalan.
- Validasi server ada.
- Role guard ada.
- Error DB ter-map.
- Test minimal untuk happy path + 1 error path.
- Lint/typecheck lulus.
- Update docs jika ada keputusan baru.

## Larangan
- Jangan bypass constraint DB.
- Jangan hapus trigger disjoint.
- Jangan expose password hash.
- Jangan tampilkan raw SQL error ke user.
- Jangan hardcode kredensial.