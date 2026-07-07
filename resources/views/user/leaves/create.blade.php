@extends('layouts.user')
@section('title', 'Ajukan Cuti')
@section('page-title', 'Ajukan Cuti Baru')

@section('content')
<div class="page-header">
    <div>
        <h2>➕ Ajukan Cuti Baru</h2>
        <p class="page-desc">Isi form di bawah ini untuk mengajukan cuti</p>
    </div>
    <a href="{{ route('user.leaves.index') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('user.leaves.store') }}">
        @csrf

        <div class="form-group">
            <label class="form-label">Tipe Cuti *</label>
            <select name="leave_type" class="form-control" required>
                <option value="tahunan" {{ old('leave_type') == 'tahunan' ? 'selected' : '' }}>Cuti Tahunan</option>
                <option value="sakit" {{ old('leave_type') == 'sakit' ? 'selected' : '' }}>Cuti Sakit</option>
                <option value="melahirkan" {{ old('leave_type') == 'melahirkan' ? 'selected' : '' }}>Cuti Melahirkan</option>
                <option value="penting" {{ old('leave_type') == 'penting' ? 'selected' : '' }}>Cuti Alasan Penting</option>
                <option value="lainnya" {{ old('leave_type') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>

        <div class="grid grid-2">
            <div class="form-group">
                <label class="form-label">Tanggal Mulai *</label>
                <input type="date" name="start_date" class="form-control" value="{{ old('start_date') }}" required>
                @error('start_date') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Selesai *</label>
                <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}" required>
                @error('end_date') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Alasan / Keterangan *</label>
            <textarea name="reason" class="form-control" rows="4" required placeholder="Jelaskan alasan pengajuan cuti Anda...">{{ old('reason') }}</textarea>
            @error('reason') <span class="form-error">{{ $message }}</span> @enderror
        </div>

        <div class="alert alert-info mt-4 mb-4">
            <span>ℹ️</span>
            <span class="text-sm">Pengajuan cuti Anda akan direview oleh Admin atau Atasan Anda. Status cuti dapat dipantau melalui halaman Cuti Saya.</span>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn btn-primary btn-lg">Kirim Pengajuan 🚀</button>
            <a href="{{ route('user.leaves.index') }}" class="btn btn-ghost btn-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
