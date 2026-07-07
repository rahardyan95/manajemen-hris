@extends('layouts.admin')
@section('title', 'Tambah Departemen')
@section('page-title', 'Tambah Departemen')
@section('content')
<div class="page-header"><div><h2>➕ Tambah Departemen Baru</h2></div><a href="{{ route('admin.departments.index') }}" class="btn btn-ghost">← Kembali</a></div>
<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('admin.departments.store') }}">
        @csrf
        <div class="form-group"><label class="form-label">Nama Departemen *</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required>@error('name')<span class="form-error">{{ $message }}</span>@enderror</div>
        <div class="form-group"><label class="form-label">Kode Departemen *</label><input type="text" name="code" class="form-control" value="{{ old('code') }}" placeholder="Contoh: IT, HR, FIN" required maxlength="10">@error('code')<span class="form-error">{{ $message }}</span>@enderror</div>
        <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea></div>
        <div class="flex gap-3 mt-6"><button type="submit" class="btn btn-primary">💾 Simpan</button><a href="{{ route('admin.departments.index') }}" class="btn btn-ghost">Batal</a></div>
    </form>
</div>
@endsection
