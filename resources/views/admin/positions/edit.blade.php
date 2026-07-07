@extends('layouts.admin')
@section('title', 'Edit Jabatan')
@section('page-title', 'Edit Jabatan')
@section('content')
<div class="page-header"><div><h2>✏️ Edit Jabatan</h2></div><a href="{{ route('admin.positions.index') }}" class="btn btn-ghost">← Kembali</a></div>
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.positions.update', $position) }}">
        @csrf @method('PUT')
        <div class="form-group"><label class="form-label">Nama *</label><input type="text" name="name" class="form-control" value="{{ old('name', $position->name) }}" required></div>
        <div class="form-group"><label class="form-label">Departemen *</label><select name="department_id" class="form-control" required>@foreach($departments as $d)<option value="{{ $d->id }}" {{ old('department_id', $position->department_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>@endforeach</select></div>
        <div class="form-group"><label class="form-label">Level</label><input type="text" name="level" class="form-control" value="{{ old('level', $position->level) }}"></div>
        <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description', $position->description) }}</textarea></div>
        <div class="form-group"><label class="form-check"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" {{ $position->is_active ? 'checked' : '' }}><span class="text-sm font-semibold">Jabatan Aktif</span></label></div>
        <div class="flex gap-3 mt-6"><button type="submit" class="btn btn-primary">💾 Simpan</button><a href="{{ route('admin.positions.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</div>
@endsection
