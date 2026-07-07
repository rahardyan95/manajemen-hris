# Walkthrough: HRIS Mobile App (Flutter)

Aplikasi Flutter untuk HRIS *Employee Self-Service* telah selesai dibangun dan dikonfigurasi dengan arsitektur BLoC, desain modern (Glassmorphism + Dark Mode), dan integrasi Realtime.

## 🌟 Apa yang Diselesaikan?

### 1. Arsitektur BLoC & Layered Architecture
Proyek ini mengadopsi standar **Clean Architecture** berlapis:
- **Core Layer:** `ApiClient` (Dio dengan token interceptor) dan `SecureStorage` (menyimpan token terenkripsi).
- **Data Layer:** Repositories untuk `Auth`, `Dashboard`, `Attendance`, `Leave`, `Announcement`, dan `Profile`.
- **Domain Layer:** Penggunaan model respons JSON standar (melalui `equatable` state).
- **Presentation Layer:** State management menggunakan `flutter_bloc`.

### 2. UI / UX Premium
Desain dibangun dengan konsep modern *Dark Mode* terinspirasi oleh standar web HRIS:
- **Warna & Tema:** `Primary Indigo` dan `Violet` gradients dengan background gelap (`#0F172A`).
- **Glassmorphism:** Kartu-kartu UI memiliki background transparan dengan blur dan subtle borders.
- **Micro-interactions:** Animasi masuk di Splash Screen dan Login, serta Bottom Navigation Bar yang dinamis.
- **GoRouter:** Navigasi berbasis rute declaratif (e.g., `/login`, `/leaves/create`).

### 3. Realtime (Laravel Reverb & Pusher)
Modul `RealtimeService` menggunakan **Pusher Channels Flutter** untuk mendengarkan WebSocket dari backend Laravel Reverb.
- Mendengarkan channel public `announcements` untuk pengumuman baru.
- Mendengarkan channel private `private-user.{id}` untuk pembaruan status cuti dan sinkronisasi dashboard secara realtime.

### 4. Push Notifications (FCM)
Struktur untuk Firebase Cloud Messaging (FCM) dan Local Notifications sudah tersedia di `NotificationService`. Notifikasi pop-up akan otomatis muncul ketika ada trigger FCM atau event internal realtime.

---

## 🏗️ Struktur Aplikasi

```mermaid
graph TD
    A[main.dart] --> B[HrisApp]
    B --> C[RealtimeService]
    B --> D[NotificationService]
    B --> E[AppRouter / GoRouter]
    
    E --> F(Splash Screen)
    E --> G(Login Screen)
    E --> H(Main Screen)
    
    H --> I[Dashboard Tab]
    H --> J[Attendance Tab]
    H --> K[Leave Tab]
    H --> L[Profile Tab]
```

## ⚠️ Tindakan Selanjutnya (Penting!)

Karena Firebase membutuhkan file konfigurasi yang terikat pada project Android/iOS spesifik Anda di console Google, Anda perlu menjalankan command ini sebelum me-release aplikasi:

> [!IMPORTANT]
> **Konfigurasi Firebase:**
> 1. Buka terminal dan jalankan `dart pub global activate flutterfire_cli`
> 2. Jalankan `flutterfire configure` di root folder `mobile/hris_mobile`
> 3. Pilih project Firebase Anda. CLI akan secara otomatis men-download `google-services.json` untuk Android dan `GoogleService-Info.plist` untuk iOS.
> 
> *Catatan: Error saat inisialisasi di `main.dart` telah di-handle dengan `try/catch` sehingga aplikasi tetap dapat berjalan saat proses development meskipun file ini belum ada.*

### Menjalankan Aplikasi
Untuk menjalankan aplikasi di emulator:
```bash
cd mobile/hris_mobile
flutter run
```
*Note: Jika menggunakan Android emulator, localhost backend (127.0.0.1) sudah kami map ke `10.0.2.2` di dalam file `api_config.dart` agar dapat terkoneksi dengan Laravel.*
