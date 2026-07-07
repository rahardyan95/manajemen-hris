<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — HRIS Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">🏢</div>
                <h2>Selamat Datang!</h2>
                <p>Masuk ke akun HRIS Anda</p>
            </div>

            <div class="card">
                @if($errors->any())
                    <div class="alert alert-danger" style="margin-bottom: 1.25rem;">
                        <span>⚠️</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                               placeholder="nama@perusahaan.com" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                               placeholder="Masukkan password" required>
                    </div>

                    <div class="form-group" style="display: flex; align-items: center; justify-content: space-between;">
                        <label class="form-check" style="cursor: pointer;">
                            <input type="checkbox" name="remember">
                            <span class="text-sm">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-full" style="justify-content: center;">
                        Masuk →
                    </button>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="text-sm" style="color: var(--primary-500);">← Kembali ke Beranda</a>
                </div>
            </div>

            <div class="text-center mt-4" style="display: flex; justify-content: center; gap: 0.5rem;">
                <button class="theme-toggle" onclick="toggleTheme()" title="Ganti tema" style="margin: 0 auto;">
                    <span class="theme-icon">🌙</span>
                </button>
            </div>

            {{-- Demo Credentials --}}
            <div class="card" style="margin-top: 1rem; background: var(--bg-tertiary);">
                <p class="text-xs text-muted text-center font-semibold mb-2">🔑 AKUN DEMO</p>
                <div class="text-xs text-muted" style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                    <div>
                        <strong>Admin:</strong><br>
                        admin@hrispro.com<br>
                        password
                    </div>
                    <div>
                        <strong>Karyawan:</strong><br>
                        user@hrispro.com<br>
                        password
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
