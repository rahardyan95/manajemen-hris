# Dashboard Consistency & Responsiveness Plan

Penyebab *dashboard* gagal muncul (blank screen) di aplikasi mobile (iOS/Android) setelah Anda login adalah **LocaleDataException**. Aplikasi mencoba menampilkan format hari/tanggal dalam bahasa Indonesia (`id_ID`) tetapi *library* lokalisasinya belum diinisialisasi.

Sebenarnya, desain UI Dashboard di Mobile sudah saya buat persis dengan versi Web (Laravel 13) yang memiliki:
- Kartu Profil (Inisial, Nama, Posisi, Departemen)
- Kartu Status Kehadiran & Tombol Clock In/Out Real-time
- Rekap Statistik (Hadir, Terlambat, Sisa Cuti, Menunggu Persetujuan)
- Daftar Pengumuman Terbaru

Namun, agar hal ini berjalan mulus dan web juga menjadi lebih responsif saat dibuka di layar HP, berikut adalah rencana perbaikannya:

## Proposed Changes

### 📱 Mobile (Flutter iOS & Android)
- **Fix Locale Crash**: Menambahkan inisialisasi `initializeDateFormatting('id_ID', null)` di `lib/main.dart` agar parsing tanggal ke bahasa Indonesia berhasil dan *dashboard* langsung muncul tanpa error.

### 🌐 Web (Laravel 13)
- **Responsive CSS Grids**: Memodifikasi `resources/css/app.css` untuk menambahkan aturan `@media` (media queries) pada utilitas grid (`.grid-2`, `.grid-3`, `.grid-4`, dll).
- **Mobile Sidebar adjustments**: Memastikan tampilan tabel, form, dan tata letak tidak rusak saat diakses melalui *browser mobile*.

> [!IMPORTANT]
> **User Review Required**
> Mohon konfirmasi apakah rencana ini sesuai? Setelah Anda setujui, saya akan langsung mengeksekusinya.
