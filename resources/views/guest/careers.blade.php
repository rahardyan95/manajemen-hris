@extends('layouts.guest')
@section('title', 'Karir')
@section('content')
<section class="section" style="padding-top: 8rem;">
    <div class="container" style="max-width: 800px;">
        <div class="text-center mb-6 animate-in">
            <h1>Bergabung dengan <span class="text-gradient">Tim Kami</span></h1>
            <p class="text-muted" style="font-size: 1.125rem; margin-top: 0.75rem;">
                Temukan peluang karir yang menarik dan kembangkan potensi Anda bersama kami.
            </p>
        </div>

        <div class="card animate-in animate-delay-1" style="margin-bottom: 1.25rem;">
            <div class="flex justify-between items-center" style="flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3>Senior Software Engineer</h3>
                    <p class="text-sm text-muted mt-1">🏛️ Departemen IT · 📍 Jakarta · 💼 Full-time</p>
                </div>
                <span class="badge badge-success">Buka</span>
            </div>
            <p class="text-muted mt-4 text-sm">
                Kami mencari Software Engineer berpengalaman untuk membangun dan mengembangkan platform HRIS kami
                dengan teknologi terbaru seperti Laravel 13 dan arsitektur microservices.
            </p>
        </div>

        <div class="card animate-in animate-delay-2" style="margin-bottom: 1.25rem;">
            <div class="flex justify-between items-center" style="flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3>UI/UX Designer</h3>
                    <p class="text-sm text-muted mt-1">🏛️ Departemen Desain · 📍 Jakarta · 💼 Full-time</p>
                </div>
                <span class="badge badge-success">Buka</span>
            </div>
            <p class="text-muted mt-4 text-sm">
                Bergabunglah sebagai UI/UX Designer untuk merancang pengalaman pengguna yang intuitif
                dan modern bagi ribuan pengguna platform kami.
            </p>
        </div>

        <div class="card animate-in animate-delay-3" style="margin-bottom: 1.25rem;">
            <div class="flex justify-between items-center" style="flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3>HR Business Partner</h3>
                    <p class="text-sm text-muted mt-1">🏛️ Departemen HR · 📍 Jakarta · 💼 Full-time</p>
                </div>
                <span class="badge badge-warning">Segera Tutup</span>
            </div>
            <p class="text-muted mt-4 text-sm">
                Posisi strategis untuk HR professional yang ingin berperan langsung dalam
                transformasi digital pengelolaan SDM perusahaan.
            </p>
        </div>

        <div class="text-center mt-6">
            <p class="text-muted">Tidak menemukan posisi yang sesuai? Kirimkan CV Anda ke <strong style="color: var(--primary-500);">karir@hrispro.co.id</strong></p>
        </div>
    </div>
</section>
@endsection
