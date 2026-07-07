@extends('layouts.admin')
@section('title', 'Edit Departemen')
@section('page-title', 'Edit Departemen')
@section('content')
<div class="page-header"><div><h2>✏️ Edit Departemen</h2><p class="page-desc">{{ $department->name }}</p></div><a href="{{ route('admin.departments.index') }}" class="btn btn-ghost">← Kembali</a></div>
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.departments.update', $department) }}">
        @csrf @method('PUT')
        <div class="form-group"><label class="form-label">Nama *</label><input type="text" name="name" class="form-control" value="{{ old('name', $department->name) }}" required></div>
        <div class="form-group"><label class="form-label">Kode *</label><input type="text" name="code" class="form-control" value="{{ old('code', $department->code) }}" required maxlength="10"></div>
        <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description', $department->description) }}</textarea></div>
        <div class="form-group"><label class="form-check"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" {{ $department->is_active ? 'checked' : '' }}><span class="text-sm font-semibold">Departemen Aktif</span></label></div>
        <div class="flex gap-3 mt-6"><button type="submit" class="btn btn-primary">💾 Simpan</button><a href="{{ route('admin.departments.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</div>
@endsection
