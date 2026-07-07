@extends('layouts.admin')
@section('title', 'Tambah Karyawan')
@section('page-title', 'Tambah Karyawan')

@section('content')
<div class="page-header">
    <div>
        <h2>➕ Tambah Karyawan Baru</h2>
        <p class="page-desc">Isi form di bawah untuk menambahkan data karyawan baru</p>
    </div>
    <a href="{{ route('admin.employees.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width: 800px;">
    <form method="POST" action="{{ route('admin.employees.store') }}">
        @csrf

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Nama Depan *</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                @error('first_name') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nama Belakang *</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                @error('last_name') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Kelamin</label>
                <select name="gender" class="form-control">
                    <option value="">Pilih</option>
                    <option value="Laki-laki" {{ old('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Departemen *</label>
                <select name="department_id" class="form-control" required>
                    <option value="">Pilih Departemen</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
                @error('department_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Jabatan *</label>
                <select name="position_id" class="form-control" required>
                    <option value="">Pilih Jabatan</option>
                    @foreach($positions as $pos)
                        <option value="{{ $pos->id }}" {{ old('position_id') == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                    @endforeach
                </select>
                @error('position_id') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal Masuk *</label>
                <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', date('Y-m-d')) }}" required>
                @error('hire_date') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Status Karyawan *</label>
                <select name="employment_status" class="form-control" required>
                    <option value="aktif" {{ old('employment_status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="percobaan" {{ old('employment_status') == 'percobaan' ? 'selected' : '' }}>Percobaan</option>
                </select>
            </div>
        </div>

        <div class="form-group" style="padding: 1rem; background: var(--bg-tertiary); border-radius: 0.75rem;">
            <label class="form-check">
                <input type="checkbox" name="create_user_account" value="1" {{ old('create_user_account') ? 'checked' : '' }}>
                <span class="text-sm font-semibold">Buatkan akun login untuk karyawan ini</span>
            </label>
            <p class="text-xs text-muted mt-1">Password default: password123 (karyawan bisa mengubahnya nanti)</p>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary btn-lg">💾 Simpan Karyawan</button>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-ghost btn-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
