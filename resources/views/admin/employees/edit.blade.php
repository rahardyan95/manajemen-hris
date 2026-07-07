@extends('layouts.admin')
@section('title', 'Edit Karyawan')
@section('page-title', 'Edit Karyawan')

@section('content')
<div class="page-header">
    <div>
        <h2>✏️ Edit Karyawan</h2>
        <p class="page-desc">{{ $employee->employee_code }} — {{ $employee->full_name }}</p>
    </div>
    <a href="{{ route('admin.employees.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width: 800px;">
    <form method="POST" action="{{ route('admin.employees.update', $employee) }}">
        @csrf @method('PUT')

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Nama Depan *</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $employee->first_name) }}" required>
                @error('first_name') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nama Belakang *</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $employee->last_name) }}" required>
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
                @error('email') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}">
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Kelamin</label>
                <select name="gender" class="form-control">
                    <option value="">Pilih</option>
                    <option value="Laki-laki" {{ old('gender', $employee->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('gender', $employee->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Alamat</label>
            <textarea name="address" class="form-control" rows="2">{{ old('address', $employee->address) }}</textarea>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Departemen *</label>
                <select name="department_id" class="form-control" required>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Jabatan *</label>
                <select name="position_id" class="form-control" required>
                    @foreach($positions as $pos)
                        <option value="{{ $pos->id }}" {{ old('position_id', $employee->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal Masuk *</label>
                <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', $employee->hire_date->format('Y-m-d')) }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">Status *</label>
                <select name="employment_status" class="form-control" required>
                    <option value="aktif" {{ old('employment_status', $employee->employment_status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="percobaan" {{ old('employment_status', $employee->employment_status) == 'percobaan' ? 'selected' : '' }}>Percobaan</option>
                    <option value="resign" {{ old('employment_status', $employee->employment_status) == 'resign' ? 'selected' : '' }}>Resign</option>
                    <option value="diberhentikan" {{ old('employment_status', $employee->employment_status) == 'diberhentikan' ? 'selected' : '' }}>Diberhentikan</option>
                </select>
            </div>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit" class="btn btn-primary btn-lg">💾 Simpan Perubahan</button>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-ghost btn-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
