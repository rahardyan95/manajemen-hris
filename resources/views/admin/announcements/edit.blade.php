@extends('layouts.admin')
@section('title', 'Edit Pengumuman')
@section('page-title', 'Edit Pengumuman')

@section('content')
<div class="page-header">
    <div>
        <h2>✏️ Edit Pengumuman</h2>
    </div>
    <a href="{{ route('admin.announcements.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width: 700px;">
    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}">
        @csrf @method('PUT')

        <div class="form-group">
            <label class="form-label">Judul *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $announcement->title) }}" required>
        </div>

        <div class="form-group">
            <label class="form-label">Konten *</label>
            <textarea name="content" class="form-control" rows="6" required>{{ old('content', $announcement->content) }}</textarea>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Prioritas *</label>
                <select name="priority" class="form-control" required>
                    <option value="rendah" {{ old('priority', $announcement->priority) == 'rendah' ? 'selected' : '' }}>Rendah</option>
                    <option value="sedang" {{ old('priority', $announcement->priority) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="tinggi" {{ old('priority', $announcement->priority) == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    <option value="urgent" {{ old('priority', $announcement->priority) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Kedaluwarsa</label>
                <input type="date" name="expires_at" class="form-control" value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d')) }}">
            </div>
        </div>

        <div class="form-group">
            <label class="form-check">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $announcement->is_active) ? 'checked' : '' }}>
                <span class="text-sm font-semibold">Pengumuman Aktif</span>
            </label>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</div>
@endsection
