# Design — Sistem Informasi IPB Robotic Club

## 1. Prinsip UI
- Clean, data-dense, mudah dipindai.
- Desktop-first, responsive.
- Gunakan tabel untuk data master, card untuk ringkasan.
- Warna status konsisten: hijau sukses, merah error, kuning warning.
- Form memakai validasi inline dan pesan error dari server.

## 2. Design Tokens
| Token | Nilai |
|---|---|
| Primary | `#1D4ED8` |
| Primary foreground | `#FFFFFF` |
| Background | `#F8FAFC` |
| Surface | `#FFFFFF` |
| Text | `#0F172A` |
| Muted | `#64748B` |
| Border | `#E2E8F0` |
| Success | `#16A34A` |
| Danger | `#DC2626` |
| Warning | `#D97706` |
| Radius | `0.75rem` |
| Font | Inter / system-ui |

## 3. Layout
- Sidebar kiri: Dashboard, Master Data, Proyek, KPI, Keuangan, Fasilitas, Laporan, Settings.
- Topbar: breadcrumb, user menu, logout.
- Content: page header + action button + filter + table/card.
- Mobile: sidebar jadi drawer.

## 4. Halaman
| Route | Nama | Komponen utama |
|---|---|---|
| `/login` | Login | AuthForm |
| `/dashboard` | Dashboard | StatCard, ChartKPI, ChartFinance, RecentActivity |
| `/divisions` | Divisi | DataTable, DialogForm |
| `/members` | Member | DataTable, MemberForm, MentorSelect |
| `/members/[nim]` | Detail Member | ProfileCard, RoleBadge, KPIHistory, Assignments |
| `/engineers` | Subclass Engineer | Tabs SE/EE/ME, DataTable |
| `/competitions` | Kompetisi | DataTable |
| `/projects` | Proyek | DataTable, ProjectForm |
| `/assignments` | Penugasan | DataTable, AssignmentForm |
| `/kpi` | KPI | Filter periode, DataTable, KPIForm |
| `/sponsors` | Sponsor | DataTable |
| `/finance` | Transaksi Keuangan | SummaryCards, DataTable, TransactionForm |
| `/facilities` | Fasilitas | DataTable |
| `/tools` | Alat | DataTable |
| `/maintenance` | Maintenance | DataTable, MaintenanceForm |
| `/reports` | Laporan | ReportTabs, ExportButton |
| `/settings/users` | User Management | DataTable, UserForm |

## 5. Komponen Reusable
- `AppShell`
- `PageHeader`
- `DataTable`
- `ConfirmDialog`
- `FormField`
- `SelectField`
- `DatePicker`
- `CurrencyInput`
- `StatusBadge`
- `EmptyState`
- `ErrorState`
- `LoadingSkeleton`
- `Pagination`
- `FilterBar`
- `StatCard`

## 6. State UI
- Loading: skeleton.
- Empty: ilustrasi + CTA.
- Error: pesan + retry.
- Success: toast.
- Validation error: inline + toast.
- Unauthorized: redirect / 403 page.

## 7. Aksesibilitas
- Semua input punya label.
- Dialog fokus terperangkap.
- Tombol punya aria-label.
- Tabel punya header jelas.
- Kontras minimal WCAG AA.

## 8. Responsive
- ≥1280: sidebar tetap, tabel penuh.
- 768–1279: sidebar collapsible.
- <768: drawer, tabel horizontal scroll, card list.