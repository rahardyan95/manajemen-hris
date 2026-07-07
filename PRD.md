# Product Requirements Document (PRD)
# HRIS Management System — Manajemen-HRIS

---

## 1. Ringkasan Produk

**Nama Produk:** Manajemen HRIS  
**Versi:** 1.0 (MVP)  
**Tanggal:** 31 Mei 2026  

Manajemen HRIS adalah sistem informasi sumber daya manusia (Human Resource Information System) yang terdiri dari **aplikasi web** berbasis Laravel 13 dan **aplikasi mobile** berbasis Flutter, yang saling terhubung secara *real-time* melalui Laravel Reverb (WebSockets) dan REST API (Laravel Sanctum).

---

## 2. Tujuan & Masalah yang Diselesaikan

| Masalah | Solusi |
|---------|--------|
| Pencatatan kehadiran manual rentan kesalahan | Clock-in/out digital terintegrasi (web & mobile) |
| Pengajuan cuti berbasis surat fisik lambat | Self-service leave management dengan approval workflow |
| Informasi perusahaan sulit tersebar | Announcement board dengan push notification real-time |
| Admin HR tidak punya data terpusat | Dashboard analytics dengan rekap statistik otomatis |
| Proses setup development environment rumit | Docker containerization untuk one-command deployment |

---

## 3. Target Pengguna

| Persona | Deskripsi | Platform |
|---------|-----------|----------|
| **Admin HR** | Mengelola karyawan, kehadiran, cuti, pengumuman | Web (desktop browser) |
| **Karyawan** | Self-service: kehadiran, cuti, profil | Web + Mobile (iOS/Android) |

---

## 4. Arsitektur Sistem

```
┌─────────────────────────────────────────────────────────┐
│                   Docker Compose Stack                   │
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
  └───────────┘  └───────┘   │ (iOS/Android)│
                              └──────────────┘
```

---

## 5. Fitur MVP (Fase 1)

### 5.1 Autentikasi & Otorisasi
- Login/Logout (Web & API)
- Role-based access: Admin dan User (Karyawan)
- Token-based auth via Laravel Sanctum (untuk Mobile)
- Session-based auth (untuk Web)

### 5.2 Dashboard
- **Admin:** Total karyawan, kehadiran hari ini, cuti pending, chart statistik
- **User/Mobile:** Profil ringkas, status kehadiran, rekap bulanan, sisa cuti, pengumuman terbaru

### 5.3 Manajemen Karyawan (Admin)
- CRUD karyawan dengan detail lengkap
- Tautkan user account dengan data karyawan
- Filter & pencarian per departemen/jabatan

### 5.4 Manajemen Departemen & Jabatan (Admin)
- CRUD departemen dan jabatan
- Relasi hierarki departemen → jabatan

### 5.5 Kehadiran (Attendance)
- Clock-in / Clock-out (Web & Mobile)
- Rekap kehadiran per karyawan per bulan
- Status: Hadir, Terlambat, Absen, Cuti, Sakit

### 5.6 Manajemen Cuti (Leave)
- Pengajuan cuti oleh karyawan (Web & Mobile)
- Approval / Rejection oleh Admin
- Jenis cuti: Tahunan, Sakit, Pribadi, Melahirkan, Paternity
- Saldo cuti otomatis (12 hari/tahun)

### 5.7 Pengumuman
- CRUD oleh Admin
- Dilihat oleh semua karyawan (Web & Mobile)
- Prioritas: Rendah, Sedang, Tinggi, Urgent
- Push notification real-time via Reverb

### 5.8 Profil Karyawan (Self-Service)
- Lihat dan edit data pribadi (telepon, alamat)
- Tampilkan informasi pekerjaan

---

## 6. Tech Stack

| Layer | Teknologi |
|-------|-----------|
| Backend | Laravel 13 (PHP 8.3+) |
| Frontend Web | Blade + Vite + Vanilla CSS |
| Mobile | Flutter (Dart) dengan BLoC pattern |
| Database | SQLite (development) |
| Real-time | Laravel Reverb + Pusher Channels Flutter |
| Auth API | Laravel Sanctum (token-based) |
| Push Notification | Firebase Cloud Messaging (FCM) |
| Container | Docker + Docker Compose |

---

## 7. Endpoint API (Mobile)

| Method | Endpoint | Deskripsi |
|--------|----------|-----------|
| POST | `/api/auth/login` | Login, mendapat token |
| POST | `/api/auth/logout` | Logout, revoke token |
| GET | `/api/auth/user` | Data user terautentikasi |
| GET | `/api/dashboard` | Data dashboard karyawan |
| GET | `/api/attendance` | Riwayat kehadiran |
| GET | `/api/attendance/today` | Status kehadiran hari ini |
| POST | `/api/attendance/clock-in` | Clock in |
| POST | `/api/attendance/clock-out` | Clock out |
| GET | `/api/leaves` | Daftar cuti |
| POST | `/api/leaves` | Ajukan cuti baru |
| GET | `/api/announcements` | Daftar pengumuman |
| GET | `/api/profile` | Data profil karyawan |
| PUT | `/api/profile` | Update profil |

---

## 8. Akun Default (Seeder)

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@hrispro.com | password |
| User (Karyawan) | user@hrispro.com | password |

---

## 9. Metrik Kesuksesan

- Semua fitur MVP berfungsi end-to-end (Web ↔ API ↔ Mobile)
- Dashboard menampilkan data real-time tanpa error
- Clock-in/out tercatat dengan benar di database
- Pengajuan dan approval cuti berjalan sesuai workflow
- Pengumuman terpush secara real-time ke mobile
- Docker Compose menjalankan seluruh stack dengan satu perintah

---

## 10. Batasan & Asumsi

- Fase 1 menggunakan SQLite (untuk kemudahan containerization tanpa external DB server)
- Payroll, Performance, dan Recruitment belum termasuk scope MVP
- Firebase FCM memerlukan konfigurasi manual per project (google-services.json / GoogleService-Info.plist)
- Mobile app didistribusikan via build lokal (belum masuk App Store / Play Store)
