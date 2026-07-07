@extends('layouts.guest')

@section('title', 'Beranda')

@section('content')
{{-- Hero Section --}}
<section class="hero">
    <div class="hero-content">
        <h1 class="animate-in">
            Kelola SDM Anda dengan
            <span class="text-gradient">Lebih Cerdas</span>
        </h1>
        <p class="animate-in animate-delay-1">
            Platform HRIS modern yang mengintegrasikan manajemen karyawan, kehadiran,
            cuti, dan analitik dalam satu sistem yang powerful dan mudah digunakan.
        </p>
        <div class="hero-actions animate-in animate-delay-2">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                🚀 Mulai Sekarang
            </a>
            <a href="{{ route('about') }}" class="btn btn-outline btn-lg">
                Pelajari Lebih Lanjut →
            </a>
        </div>
    </div>
</section>

{{-- Stats Section --}}
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="grid grid-4" style="max-width: 900px; margin: 0 auto;">
            <div class="text-center animate-on-scroll">
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary-500);">500+</div>
                <div class="text-muted text-sm font-semibold">Karyawan Terkelola</div>
            </div>
            <div class="text-center animate-on-scroll">
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--success-500);">98%</div>
                <div class="text-muted text-sm font-semibold">Tingkat Kehadiran</div>
            </div>
            <div class="text-center animate-on-scroll">
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--accent-500);">15+</div>
                <div class="text-muted text-sm font-semibold">Departemen</div>
            </div>
            <div class="text-center animate-on-scroll">
                <div style="font-size: 2.5rem; font-weight: 900; color: var(--warning-500);">24/7</div>
                <div class="text-muted text-sm font-semibold">Akses Mandiri</div>
            </div>
        </div>
    </div>
</section>

{{-- Features Section --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Fitur <span class="text-gradient">Unggulan</span></h2>
            <p>Semua yang Anda butuhkan untuk mengelola sumber daya manusia dengan efisien dan modern.</p>
        </div>

        <div class="grid grid-3">
            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background: var(--primary-50); color: var(--primary-500);">👥</div>
                <h3>Manajemen Karyawan</h3>
                <p>Kelola data karyawan secara lengkap termasuk informasi pribadi, departemen, jabatan, dan riwayat kerja.</p>
            </div>

            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background: var(--success-50); color: var(--success-500);">⏰</div>
                <h3>Kehadiran Real-time</h3>
                <p>Sistem clock-in/clock-out digital dengan pelacakan kehadiran real-time dan laporan harian otomatis.</p>
            </div>

            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background: var(--accent-500); background: linear-gradient(135deg, rgba(139,92,246,0.1), rgba(99,102,241,0.1)); color: var(--accent-500);">📅</div>
                <h3>Manajemen Cuti</h3>
                <p>Pengajuan cuti online dengan alur persetujuan otomatis dan perhitungan saldo cuti real-time.</p>
            </div>

            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background: var(--warning-50); color: var(--warning-500);">📊</div>
                <h3>Dashboard Analytics</h3>
                <p>Visualisasi data karyawan dengan grafik interaktif untuk pengambilan keputusan yang lebih cerdas.</p>
            </div>

            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background: var(--danger-50); color: var(--danger-500);">🔐</div>
                <h3>Akses Berbasis Peran</h3>
                <p>Keamanan berlapis dengan hak akses berbeda untuk Admin dan Karyawan sesuai kebutuhan.</p>
            </div>

            <div class="feature-card animate-on-scroll">
                <div class="feature-icon" style="background: var(--info-50); color: var(--info-500);">📱</div>
                <h3>Portal Self-Service</h3>
                <p>Karyawan dapat mengakses data pribadi, kehadiran, dan cuti secara mandiri kapan saja.</p>
            </div>
        </div>
    </div>
</section>

{{-- Announcements --}}
@if($announcements->count() > 0)
<section class="section" style="background: var(--bg-secondary);">
    <div class="container">
        <div class="section-header">
            <h2>Pengumuman <span class="text-gradient">Terbaru</span></h2>
            <p>Informasi dan berita terkini dari perusahaan.</p>
        </div>

        <div class="grid grid-3">
            @foreach($announcements as $announcement)
            <div class="card animate-on-scroll">
                <div class="flex items-center gap-2 mb-4">
                    <span class="badge {{ $announcement->priority === 'urgent' ? 'badge-danger' : ($announcement->priority === 'tinggi' ? 'badge-warning' : 'badge-info') }}">
                        {{ ucfirst($announcement->priority) }}
                    </span>
                    <span class="text-xs text-muted">{{ $announcement->published_at?->diffForHumans() ?? $announcement->created_at->diffForHumans() }}</span>
                </div>
                <h4 style="margin-bottom: 0.5rem;">{{ $announcement->title }}</h4>
                <p class="text-sm text-muted">{{ Str::limit(strip_tags($announcement->content), 120) }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA Section --}}
<section class="section">
    <div class="container">
        <div class="card-glass text-center" style="padding: 3rem; max-width: 700px; margin: 0 auto;">
            <h2 style="margin-bottom: 0.75rem;">Siap untuk <span class="text-gradient">Memulai</span>?</h2>
            <p class="text-muted" style="margin-bottom: 1.5rem;">
                Masuk ke dashboard untuk mulai mengelola sumber daya manusia dengan lebih efisien.
            </p>
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                Masuk ke Dashboard →
            </a>
        </div>
    </div>
</section>
@endsection
