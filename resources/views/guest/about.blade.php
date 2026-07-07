@extends('layouts.guest')
@section('title', 'Tentang Kami')
@section('content')
<section class="section" style="padding-top: 8rem;">
    <div class="container" style="max-width: 800px;">
        <div class="text-center mb-6 animate-in">
            <h1>Tentang <span class="text-gradient">HRISPro</span></h1>
            <p class="text-muted" style="font-size: 1.125rem; margin-top: 0.75rem;">
                Kami berkomitmen untuk menyediakan solusi manajemen SDM terbaik bagi perusahaan modern.
            </p>
        </div>

        <div class="card animate-in animate-delay-1" style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem;">🎯 Visi Kami</h3>
            <p class="text-muted">
                Menjadi platform HRIS terdepan di Indonesia yang membantu perusahaan mengelola sumber daya manusia
                secara efisien, transparan, dan data-driven. Kami percaya bahwa karyawan adalah aset terpenting
                perusahaan, dan pengelolaan yang baik dimulai dari sistem yang baik.
            </p>
        </div>

        <div class="card animate-in animate-delay-2" style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1rem;">💡 Misi Kami</h3>
            <ul style="color: var(--text-secondary); padding-left: 1.25rem; display: flex; flex-direction: column; gap: 0.5rem;">
                <li>Menyederhanakan proses administratif HR agar tim bisa fokus pada hal yang strategis</li>
                <li>Memberikan pengalaman self-service terbaik bagi karyawan</li>
                <li>Menyediakan analitik dan insight berbasis data untuk pengambilan keputusan</li>
                <li>Menjamin keamanan dan privasi data karyawan</li>
            </ul>
        </div>

        <div class="grid grid-3 animate-in animate-delay-3">
            <div class="card text-center">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">🚀</div>
                <h4>Inovasi</h4>
                <p class="text-sm text-muted mt-1">Selalu mengadopsi teknologi terbaru</p>
            </div>
            <div class="card text-center">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">🤝</div>
                <h4>Kolaborasi</h4>
                <p class="text-sm text-muted mt-1">Bekerja sama untuk hasil terbaik</p>
            </div>
            <div class="card text-center">
                <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔒</div>
                <h4>Keamanan</h4>
                <p class="text-sm text-muted mt-1">Data Anda aman bersama kami</p>
            </div>
        </div>
    </div>
</section>
@endsection
