# User Flow

## 1. Login
```mermaid
flowchart TD
  A[User buka /login] --> B[Input email/password]
  B --> C{Valid?}
  C -- Tidak --> D[Tampilkan error]
  C -- Ya --> E[Cek role]
  E --> F[Redirect /dashboard]
```

## 2. CRUD Member
```mermaid
flowchart TD
  A[/members] --> B[Klik Tambah/Edit]
  B --> C[Isi form]
  C --> D[Validasi Zod]
  D -- Gagal --> E[Error inline]
  D -- Lolos --> F[Server Action]
  F --> G{Constraint DB lolos?}
  G -- Tidak --> H[Mapping error DB ke pesan UI]
  G -- Ya --> I[Simpan + audit log]
  I --> J[Toast sukses + refresh tabel]
```

## 3. Assign Subclass Engineer
```mermaid
flowchart TD
  A[/engineers] --> B[Pilih tab SE/EE/ME]
  B --> C[Pilih member]
  C --> D{Member sudah punya subclass lain?}
  D -- Ya --> E[Tolak: disjoint]
  D -- Tidak --> F[Insert subclass]
  F --> G[Trigger DB cek disjoint]
  G -- Gagal --> E
  G -- Lolos --> H[Sukses]
```

## 4. Transaksi Keuangan
```mermaid
flowchart TD
  A[/finance] --> B[Klik Tambah]
  B --> C[Pilih jenis in/out]
  C --> D{Jenis out?}
  D -- Ya --> E[Sponsor dikunci null]
  D -- Tidak --> F[Sponsor opsional]
  E --> G[Submit]
  F --> G
  G --> H{Validasi + CHECK DB}
  H -- Gagal --> I[Pesan error]
  H -- Lolos --> J[Simpan]
```

## 5. Dashboard
- Admin/Pengurus: lihat semua ringkasan.
- Anggota: lihat ringkasan pribadi: KPI terbaru, proyek, mentor.