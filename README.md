# 🏢 Manajemen HRIS — Human Resource Information System

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/Flutter-3.x-02569B?style=for-the-badge&logo=flutter&logoColor=white" alt="Flutter">
  <img src="https://img.shields.io/badge/PHP-8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.3+">
  <img src="https://img.shields.io/badge/SQLite-Database-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="MIT License">
</p>

Sistem informasi sumber daya manusia (HRIS) **full-stack** yang terdiri dari aplikasi **web** (Laravel 13 + Blade) dan **mobile** (Flutter + BLoC), terhubung secara **real-time** melalui WebSockets (Laravel Reverb) dan REST API (Laravel Sanctum).

---

## ✨ Fitur Utama

| Modul | Web (Admin) | Web (User) | Mobile |
|-------|:-----------:|:----------:|:------:|
| **Dashboard** dengan statistik & chart | ✅ | ✅ | ✅ |
| **Manajemen Karyawan** (CRUD) | ✅ | — | — |
| **Manajemen Departemen & Jabatan** | ✅ | — | — |
| **Clock In / Clock Out** digital | ✅ | ✅ | ✅ |
| **Rekap Kehadiran** bulanan | ✅ | ✅ | ✅ |
| **Pengajuan Cuti** + approval workflow | ✅ | ✅ | ✅ |
| **Pengumuman** dengan prioritas | ✅ (CRUD) | ✅ (View) | ✅ (View) |
| **Profil Karyawan** self-service | — | ✅ | ✅ |
| **Real-time Notifications** (WebSocket) | ✅ | ✅ | ✅ |
| **Dark Mode** | ✅ | ✅ | ✅ |

---

## 🏗️ Arsitektur Sistem

```
┌─────────────────────────────────────────────────────────┐
│                    Application Stack                     │
│                                                          │
│  ┌──────────┐  ┌──────────┐  ┌───────────┐  ┌────────┐ │
│  │ Laravel  │  │  Vite    │  │  Reverb   │  │ SQLite │ │
│  │ API/Web  │  │  (build) │  │ WebSocket │  │   DB   │ │
│  │ :8000    │  │          │  │  :8080    │  │        │ │
│  └────┬─────┘  └──────────┘  └─────┬─────┘  └────────┘ │
│       │                            │                     │
└───────┼────────────────────────────┼─────────────────────┘
        │            │               │
  ┌─────┴─────┐  ┌───┴───┐   ┌──────┴──────┐
  │  Browser  │  │  Web  │   │   Flutter   │
  │ (Admin)   │  │ (User)│   │ Mobile App  │
  └───────────┘  └───────┘   └─────────────┘
```

---

## 🛠️ Tech Stack

| Layer | Teknologi |
|-------|-----------|
| **Backend** | Laravel 13 (PHP 8.3+) |
| **Frontend Web** | Blade Templates + Vite + Vanilla CSS |
| **Mobile** | Flutter (Dart) + BLoC Pattern |
| **Database** | SQLite |
| **Real-time** | Laravel Reverb (WebSockets) |
| **Auth API** | Laravel Sanctum (Token-based) |
| **Auth Web** | Session-based dengan role middleware |
| **Push Notification** | Firebase Cloud Messaging (FCM) |

---

## 📋 Prasyarat

- PHP 8.3+
- Composer 2.x
- Node.js 18+ & npm
- Flutter 3.x (untuk mobile app)
- SQLite3

---

## 🚀 Instalasi & Setup

### 1. Clone Repository

```bash
git clone https://github.com/username/manajemen-hris.git
cd manajemen-hris
```

### 2. Install Dependencies

```bash
# Backend (Laravel)
composer install

# Frontend (Vite)
npm install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Setup Database

```bash
# Buat file SQLite
touch database/database.sqlite

# Jalankan migration + seeder
php artisan migrate --seed
```

### 5. Jalankan Aplikasi

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev

# Terminal 3: WebSocket (opsional)
php artisan reverb:start
```

Buka `http://localhost:8000` di browser.

---

### 📱 Setup Mobile App (Flutter)

```bash
cd mobile/hris_mobile

# Install dependencies
flutter pub get

# Konfigurasi Firebase (opsional, untuk push notification)
dart pub global activate flutterfire_cli
flutterfire configure

# Jalankan di emulator/simulator
flutter run --dart-define=REVERB_APP_KEY=your_reverb_key
```

---

## 🔑 Akun Demo

| Role | Email | Password |
|------|-------|----------|
| **Admin** | `admin@hrispro.com` | `password` |
| **Karyawan** | `user@hrispro.com` | `password` |

> Jalankan `php artisan migrate:fresh --seed` untuk mereset data demo.

---

## 📁 Struktur Project

```
manajemen-hris/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Dashboard, Employee, Department, dll
│   │   ├── Api/            # REST API untuk mobile
│   │   ├── Auth/           # Login/Logout
│   │   └── User/           # Employee self-service
│   └── Models/             # Eloquent models
├── database/
│   ├── migrations/         # Schema database
│   └── seeders/            # Data demo
├── resources/
│   ├── css/app.css         # Custom design system
│   └── views/
│       ├── admin/          # Panel admin
│       ├── auth/           # Login page
│       ├── guest/          # Landing page
│       ├── layouts/        # Blade layouts
│       └── user/           # Panel karyawan
├── routes/
│   ├── web.php             # Web routes
│   └── api.php             # API routes (Sanctum)
├── mobile/
│   └── hris_mobile/        # Flutter app (BLoC architecture)
│       ├── lib/
│       │   ├── blocs/      # State management
│       │   ├── config/     # API config
│       │   ├── core/       # Network, storage, services
│       │   ├── data/       # Repositories
│       │   └── ui/         # Screens & widgets
│       └── pubspec.yaml
└── PRD.md                  # Product Requirements Document
```

---

## 🔌 API Endpoints (Mobile)

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| `POST` | `/api/auth/login` | Login, mendapat token |
| `POST` | `/api/auth/logout` | Logout, revoke token |
| `GET` | `/api/auth/user` | Data user terautentikasi |
| `GET` | `/api/dashboard` | Data dashboard karyawan |
| `GET` | `/api/attendance` | Riwayat kehadiran |
| `GET` | `/api/attendance/today` | Status kehadiran hari ini |
| `POST` | `/api/attendance/clock-in` | Clock in |
| `POST` | `/api/attendance/clock-out` | Clock out |
| `GET` | `/api/leaves` | Daftar cuti |
| `POST` | `/api/leaves` | Ajukan cuti baru |
| `GET` | `/api/announcements` | Daftar pengumuman |
| `GET` | `/api/profile` | Data profil karyawan |
| `PUT` | `/api/profile` | Update profil |

Semua endpoint (kecuali login) memerlukan header `Authorization: Bearer {token}`.

---

## 🎨 Highlights

- **Design System Premium** — Dark/Light mode, glassmorphism cards, gradient accents, micro-animations
- **Role-Based Access Control** — Admin dan User dengan middleware terpisah
- **Real-time Updates** — WebSocket via Laravel Reverb untuk notifikasi instan
- **Clean Architecture** (Mobile) — BLoC pattern, repository layer, secure storage
- **Responsive** — Web UI responsif untuk desktop dan mobile browser

---

## 📄 Lisensi

Project ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
