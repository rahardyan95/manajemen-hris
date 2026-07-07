@extends('layouts.admin')
@section('title', 'Buat Pengumuman')
@section('page-title', 'Buat Pengumuman')
@section('content')
<div class="page-header"><div><h2>➕ Buat Pengumuman Baru</h2></div><a href="{{ route('admin.announcements.index') }}" class="btn btn-ghost">← Kembali</a></div>
<div class="card" style="max-width: 700px;">
    <form method="POST" action="{{ route('admin.announcements.store') }}">
        @csrf
        <div class="form-group"><label class="form-label">Judul *</label><input type="text" name="title" class="form-control" value="{{ old('title') }}" required>@error('title')<span class="form-error">{{ $message }}</span>@enderror</div>
        <div class="form-group"><label class="form-label">Konten *</label><textarea name="content" class="form-control" rows="6" required>{{ old('content') }}</textarea>@error('content')<span class="form-error">{{ $message }}</span>@enderror</div>
        <div class="grid grid-2">
            <div class="form-group"><label class="form-label">Prioritas *</label><select name="priority" class="form-control" required><option value="rendah">Rendah</option><option value="sedang" selected>Sedang</option><option value="tinggi">Tinggi</option><option value="urgent">Urgent</option></select></div>
            <div class="form-group"><label class="form-label">Kedaluwarsa</label><input type="date" name="expires_at" class="form-control" value="{{ old('expires_at') }}"></div>
        </div>
        <div class="flex gap-3 mt-6"><button type="submit" class="btn btn-primary">📢 Publikasikan</button><a href="{{ route('admin.announcements.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</div>
@endsection
