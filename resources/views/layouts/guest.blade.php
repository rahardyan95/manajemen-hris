<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="HRIS Management System — Sistem Manajemen Sumber Daya Manusia modern dan terintegrasi">
    <title>@yield('title', 'HRIS Management') — Manajemen SDM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{-- Navbar --}}
    <nav class="guest-navbar" id="guestNavbar">
        <a href="{{ route('home') }}" class="nav-brand">
            <span class="brand-dot">🏢</span>
            <span>HRIS<span style="color: var(--primary-500);">Pro</span></span>
        </a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang</a></li>
            <li><a href="{{ route('careers') }}" class="{{ request()->routeIs('careers') ? 'active' : '' }}">Karir</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
            <li>
                <button class="theme-toggle" onclick="toggleTheme()" title="Ganti tema">
                    <span class="theme-icon">🌙</span>
                </button>
            </li>
            <li>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="btn btn-primary btn-sm">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk</a>
                @endauth
            </li>
        </ul>
    </nav>

    {{-- Page Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="guest-footer">
        <div class="container">
            <p>© {{ date('Y') }} <strong>HRISPro</strong> — Sistem Manajemen SDM Modern. Dibangun dengan ❤️ menggunakan Laravel 13.</p>
        </div>
    </footer>
</body>
</html>
