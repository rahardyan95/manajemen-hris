# HRIS Management System — Laravel 13

Aplikasi web untuk manajemen Human Resource Information System (HRIS) menggunakan **Laravel 13** (dirilis Maret 2026, PHP 8.3+). Sistem ini mencakup halaman publik, autentikasi, serta panel Admin dan User dengan fitur-fitur HRIS modern.

## Rekomendasi Fitur Terbaru HRIS 2026

Berdasarkan tren terkini, berikut fitur yang direkomendasikan selain halaman-halaman dasar:

| # | Fitur | Deskripsi |
|---|-------|-----------|
| 1 | **Employee Self-Service Portal** | Karyawan bisa kelola data pribadi, slip gaji, cuti, dan dokumen secara mandiri |
| 2 | **Attendance & Time Tracking** | Clock-in/clock-out, integrasi GPS, laporan kehadiran real-time |
| 3 | **Leave Management** | Pengajuan cuti, approval workflow, saldo cuti otomatis |
| 4 | **Payroll Management** | Perhitungan gaji, potongan, tunjangan, dan slip gaji digital |
| 5 | **Performance Management** | KPI tracking, review berkala, 360° feedback |
| 6 | **Recruitment & Onboarding** | Job posting, applicant tracking, checklist onboarding |
| 7 | **Organization Chart** | Visualisasi struktur organisasi interaktif |
| 8 | **AI-Powered Analytics Dashboard** | Prediksi turnover, analisis sentiment karyawan, workforce planning |
| 9 | **Document Management** | Upload & kelola surat keputusan, kontrak, sertifikat |
| 10 | **Announcement & News Board** | Pengumuman perusahaan, berita internal |
| 11 | **Employee Directory** | Pencarian karyawan dengan filter departemen, jabatan |
| 12 | **Training & Development** | Tracking pelatihan, sertifikasi, learning path |

> [!IMPORTANT]
> Untuk fase pertama (MVP), kita akan fokus membangun **fondasi** dengan fitur inti: Authentication, Dashboard, Employee Management, Attendance, Leave Management, dan Announcements. Fitur lanjutan (Payroll, Performance, Recruitment, AI Analytics) bisa ditambahkan di fase berikutnya.

---

## Tech Stack

| Komponen | Teknologi |
|----------|-----------|
| Framework | Laravel 13 (PHP 8.3+) |
| Frontend | Blade Templates + Vite + Bootstrap 5 / Vanilla CSS |
| Database | MySQL 8 |
| Auth | Laravel Breeze (dengan role-based access) |
| Icons | Bootstrap Icons |
| Charts | Chart.js (untuk dashboard analytics) |

---

## Proposed Changes

### 1. Project Setup & Configuration

#### [NEW] Laravel 13 Project
- Inisialisasi project menggunakan `composer create-project laravel/laravel .`
- Install Laravel Breeze untuk authentication scaffolding
- Konfigurasi `.env` untuk database MySQL

---

### 2. Database Schema & Models

#### [NEW] Migration Files

**Users Table** (modifikasi default):
- `id`, `name`, `email`, `password`, `role` (enum: admin, user, guest), `employee_id` (FK), `avatar`, `timestamps`

**Departments Table:**
- `id`, `name`, `code`, `description`, `head_id` (FK to employees), `timestamps`

**Positions Table:**
- `id`, `name`, `department_id` (FK), `level`, `description`, `timestamps`

**Employees Table:**
- `id`, `employee_code`, `user_id` (FK), `first_name`, `last_name`, `email`, `phone`, `date_of_birth`, `gender`, `address`, `department_id` (FK), `position_id` (FK), `hire_date`, `employment_status` (enum: active, probation, resigned, terminated), `photo`, `timestamps`

**Attendances Table:**
- `id`, `employee_id` (FK), `date`, `clock_in`, `clock_out`, `status` (enum: present, late, absent, leave, sick), `notes`, `timestamps`

**Leaves Table:**
- `id`, `employee_id` (FK), `leave_type` (enum: annual, sick, personal, maternity, paternity), `start_date`, `end_date`, `reason`, `status` (enum: pending, approved, rejected), `approved_by` (FK to users), `timestamps`

**Announcements Table:**
- `id`, `title`, `content`, `author_id` (FK to users), `priority` (enum: low, medium, high, urgent), `published_at`, `expires_at`, `is_active`, `timestamps`

#### [NEW] Models
- `User`, `Department`, `Position`, `Employee`, `Attendance`, `Leave`, `Announcement`
- Eloquent relationships antara semua model

#### [NEW] Seeders & Factories
- Seeder untuk admin user default, sample departments, positions
- Factories untuk generate data dummy karyawan, attendance, dll.

---

### 3. Authentication & Authorization

#### [NEW] Middleware
- `RoleMiddleware` — cek role user (admin/user)
- Route groups berdasarkan role

#### [MODIFY] Auth Routes
- Login, Register, Forgot Password (dari Breeze)
- Redirect berdasarkan role setelah login

---

### 4. Halaman & Routes

#### Halaman Guest (Publik, tanpa login)
| Route | View | Deskripsi |
|-------|------|-----------|
| `/` | `home` | Landing page perusahaan dengan info umum |
| `/about` | `about` | Tentang perusahaan |
| `/careers` | `careers` | Lowongan pekerjaan yang tersedia |
| `/careers/{id}` | `career-detail` | Detail lowongan |
| `/contact` | `contact` | Form kontak |
| `/login` | `auth.login` | Halaman login |

#### Halaman Admin (Full Access)
| Route | View | Deskripsi |
|-------|------|-----------|
| `/admin/dashboard` | `admin.dashboard` | Dashboard utama dengan statistik & charts |
| `/admin/employees` | `admin.employees.index` | CRUD karyawan |
| `/admin/employees/create` | `admin.employees.create` | Form tambah karyawan |
| `/admin/employees/{id}` | `admin.employees.show` | Detail karyawan |
| `/admin/departments` | `admin.departments.index` | CRUD departemen |
| `/admin/positions` | `admin.positions.index` | CRUD jabatan |
| `/admin/attendance` | `admin.attendance.index` | Rekap kehadiran semua karyawan |
| `/admin/leaves` | `admin.leaves.index` | Kelola pengajuan cuti |
| `/admin/announcements` | `admin.announcements.index` | CRUD pengumuman |
| `/admin/users` | `admin.users.index` | Manajemen user & role |
| `/admin/reports` | `admin.reports.index` | Laporan & analytics |
| `/admin/settings` | `admin.settings.index` | Pengaturan sistem |

#### Halaman User (Employee Self-Service)
| Route | View | Deskripsi |
|-------|------|-----------|
| `/user/dashboard` | `user.dashboard` | Dashboard personal karyawan |
| `/user/profile` | `user.profile` | Edit profil karyawan |
| `/user/attendance` | `user.attendance` | Clock-in/out & riwayat kehadiran |
| `/user/leaves` | `user.leaves.index` | Pengajuan & riwayat cuti |
| `/user/leaves/create` | `user.leaves.create` | Form ajukan cuti baru |
| `/user/payslip` | `user.payslip` | Slip gaji (placeholder/coming soon) |
| `/user/announcements` | `user.announcements` | Lihat pengumuman |
| `/user/directory` | `user.directory` | Employee directory |

---

### 5. Controllers

#### [NEW] Controllers
- `HomeController` — halaman publik
- `Admin\DashboardController` — dashboard admin
- `Admin\EmployeeController` — CRUD karyawan
- `Admin\DepartmentController` — CRUD departemen
- `Admin\PositionController` — CRUD jabatan
- `Admin\AttendanceController` — kelola kehadiran
- `Admin\LeaveController` — kelola cuti
- `Admin\AnnouncementController` — CRUD pengumuman
- `Admin\UserController` — manajemen user
- `Admin\ReportController` — laporan
- `User\DashboardController` — dashboard user
- `User\ProfileController` — profil user
- `User\AttendanceController` — kehadiran user
- `User\LeaveController` — cuti user
- `User\AnnouncementController` — pengumuman user

---

### 6. Frontend & UI Design

#### Design System
- **Color Palette**: Modern dark sidebar dengan gradient accent (indigo → violet)
- **Typography**: Inter font dari Google Fonts
- **Layout**: Sidebar navigation + top navbar untuk panel admin/user
- **Cards**: Glassmorphism effect untuk stat cards
- **Animations**: Smooth transitions, hover effects, micro-animations
- **Responsive**: Mobile-first approach

#### [NEW] Blade Layouts
- `layouts/app.blade.php` — layout utama guest
- `layouts/admin.blade.php` — layout panel admin (sidebar + topbar)
- `layouts/user.blade.php` — layout panel user (sidebar + topbar)

#### [NEW] CSS/Assets
- Custom CSS dengan design system premium
- Vite untuk asset bundling

---

## Open Questions

> [!IMPORTANT]
> **Database**: Apakah Anda sudah punya MySQL terinstall? Atau ingin menggunakan SQLite saja untuk development?

> [!IMPORTANT]
> **Bahasa**: Apakah interface aplikasi menggunakan Bahasa Indonesia atau English?

> [!IMPORTANT]
> **Scope Fase 1**: Apakah setuju dengan scope MVP di atas (Auth, Dashboard, Employee CRUD, Attendance, Leave, Announcements)? Atau ada fitur prioritas lain?

> [!IMPORTANT]
> **Design Reference**: Apakah ada preferensi desain tertentu? (misal: dark theme, light theme, warna brand tertentu?)

---

## Verification Plan

### Automated Tests
- `php artisan test` — menjalankan feature & unit test
- Test login/register flow
- Test CRUD operations untuk setiap modul
- Test middleware role authorization

### Manual Verification
- `php artisan serve` — jalankan server lokal
- Verifikasi semua halaman guest accessible tanpa login
- Verifikasi redirect setelah login berdasarkan role
- Verifikasi admin bisa akses semua fitur
- Verifikasi user hanya bisa akses fitur employee self-service
- Cek responsivitas di berbagai ukuran layar
