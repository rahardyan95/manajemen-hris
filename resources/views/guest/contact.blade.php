@extends('layouts.guest')
@section('title', 'Kontak')
@section('content')
<section class="section" style="padding-top: 8rem;">
    <div class="container" style="max-width: 700px;">
        <div class="text-center mb-6 animate-in">
            <h1>Hubungi <span class="text-gradient">Kami</span></h1>
            <p class="text-muted" style="font-size: 1.125rem; margin-top: 0.75rem;">
                Punya pertanyaan atau ingin tahu lebih lanjut? Jangan ragu untuk menghubungi kami.
            </p>
        </div>

        <div class="grid grid-3 mb-6 animate-in animate-delay-1">
            <div class="card text-center">
                <div style="font-size: 1.75rem; margin-bottom: 0.5rem;">📧</div>
                <h4>Email</h4>
                <p class="text-sm text-muted mt-1">info@hrispro.co.id</p>
            </div>
            <div class="card text-center">
                <div style="font-size: 1.75rem; margin-bottom: 0.5rem;">📞</div>
                <h4>Telepon</h4>
                <p class="text-sm text-muted mt-1">(021) 555-0123</p>
            </div>
            <div class="card text-center">
                <div style="font-size: 1.75rem; margin-bottom: 0.5rem;">📍</div>
                <h4>Alamat</h4>
                <p class="text-sm text-muted mt-1">Jakarta, Indonesia</p>
            </div>
        </div>

        <div class="card animate-in animate-delay-2">
            <h3 style="margin-bottom: 1.5rem;">Kirim Pesan</h3>
            <form>
                <div class="grid grid-2">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama Anda">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="nama@email.com">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Subjek</label>
                    <input type="text" class="form-control" placeholder="Subjek pesan">
                </div>
                <div class="form-group">
                    <label class="form-label">Pesan</label>
                    <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda..."></textarea>
                </div>
                <button type="button" class="btn btn-primary btn-lg w-full" onclick="alert('Terima kasih! Pesan Anda telah terkirim.')">
                    Kirim Pesan →
                </button>
            </form>
        </div>
    </div>
</section>
@endsection
