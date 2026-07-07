<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — HRIS Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-layout">
        {{-- Sidebar Overlay --}}
        <div class="sidebar-overlay" onclick="closeSidebar()"></div>

        {{-- Sidebar --}}
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="brand-icon">🏢</div>
                <div>
                    <div class="brand-text">HRISPro</div>
                    <div class="brand-sub">Admin Panel</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="nav-section">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">📊</span>
                    <span>Dashboard</span>
                </a>

                <div class="nav-section">Manajemen SDM</div>
                <a href="{{ route('admin.employees.index') }}" class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
                    <span class="nav-icon">👥</span>
                    <span>Karyawan</span>
                </a>
                <a href="{{ route('admin.departments.index') }}" class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
                    <span class="nav-icon">🏛️</span>
                    <span>Departemen</span>
                </a>
                <a href="{{ route('admin.positions.index') }}" class="nav-link {{ request()->routeIs('admin.positions.*') ? 'active' : '' }}">
                    <span class="nav-icon">💼</span>
                    <span>Jabatan</span>
                </a>

                <div class="nav-section">Kehadiran & Cuti</div>
                <a href="{{ route('admin.attendance.index') }}" class="nav-link {{ request()->routeIs('admin.attendance.*') ? 'active' : '' }}">
                    <span class="nav-icon">⏰</span>
                    <span>Kehadiran</span>
                </a>
                <a href="{{ route('admin.leaves.index') }}" class="nav-link {{ request()->routeIs('admin.leaves.*') ? 'active' : '' }}">
                    <span class="nav-icon">📅</span>
                    <span>Pengajuan Cuti</span>
                    @php $pendingCount = \App\Models\Leave::where('status', 'menunggu')->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="nav-badge">{{ $pendingCount }}</span>
                    @endif
                </a>

                <div class="nav-section">Konten</div>
                <a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                    <span class="nav-icon">📢</span>
                    <span>Pengumuman</span>
                </a>
            </nav>

            {{-- Sidebar Footer --}}
            <div style="padding: 1rem 1.5rem; border-top: 1px solid rgba(255,255,255,0.1);">
                <a href="{{ route('home') }}" class="nav-link" style="padding: 0.5rem 0;">
                    <span class="nav-icon">🌐</span>
                    <span>Lihat Website</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="nav-link" style="width: 100%; background: none; border: none; color: inherit; cursor: pointer; font: inherit; padding: 0.5rem 0;">
                        <span class="nav-icon">🚪</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="main-content">
            {{-- Topbar --}}
            <header class="topbar">
                <div class="topbar-left">
                    <button class="sidebar-toggle" onclick="toggleSidebar()">☰</button>
                    <h1>@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="topbar-right">
                    <button class="theme-toggle" onclick="toggleTheme()" title="Ganti tema">
                        <span class="theme-icon">🌙</span>
                    </button>
                    <div class="user-menu">
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                        <div class="user-info">
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-role">Administrator</div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <div class="page-content">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="alert alert-success" data-auto-dismiss>
                        <span>✅</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger" data-auto-dismiss>
                        <span>❌</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
