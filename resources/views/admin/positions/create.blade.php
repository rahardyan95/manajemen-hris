@extends('layouts.admin')
@section('title', 'Tambah Jabatan')
@section('page-title', 'Tambah Jabatan')
@section('content')
<div class="page-header"><div><h2>➕ Tambah Jabatan Baru</h2></div><a href="{{ route('admin.positions.index') }}" class="btn btn-ghost">← Kembali</a></div>
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.positions.store') }}">
        @csrf
        <div class="form-group"><label class="form-label">Nama Jabatan *</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required>@error('name')<span class="form-error">{{ $message }}</span>@enderror</div>
        <div class="form-group"><label class="form-label">Departemen *</label><select name="department_id" class="form-control" required><option value="">Pilih Departemen</option>@foreach($departments as $d)<option value="{{ $d->id }}" {{ old('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>@endforeach</select>@error('department_id')<span class="form-error">{{ $message }}</span>@enderror</div>
        <div class="form-group"><label class="form-label">Level</label><input type="text" name="level" class="form-control" value="{{ old('level') }}" placeholder="Contoh: Junior, Senior, Lead"></div>
        <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
        <div class="flex gap-3 mt-6"><button type="submit" class="btn btn-primary">💾 Simpan</button><a href="{{ route('admin.positions.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</div>
@endsection
