@extends('layouts.admin')
@section('title', 'Detail Karyawan')
@section('page-title', 'Detail Karyawan')

@section('content')
<div class="page-header">
    <div>
        <h2>{{ $employee->full_name }}</h2>
        <p class="page-desc">{{ $employee->employee_code }} · {{ $employee->department->name ?? '-' }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-primary btn-sm">✏️ Edit</a>
        <a href="{{ route('admin.employees.index') }}" class="btn btn-ghost btn-sm">← Kembali</a>
    </div>
</div>

<div class="grid grid-3 mb-6">
    <div class="card">
        <h4 style="margin-bottom: 1rem;">📋 Informasi Pribadi</h4>
        <div class="flex flex-col gap-3">
            <div><span class="text-xs text-muted">Email</span><br><span class="font-semibold text-sm">{{ $employee->email }}</span></div>
            <div><span class="text-xs text-muted">Telepon</span><br><span class="font-semibold text-sm">{{ $employee->phone ?? '-' }}</span></div>
            <div><span class="text-xs text-muted">Tanggal Lahir</span><br><span class="font-semibold text-sm">{{ $employee->date_of_birth?->format('d M Y') ?? '-' }}</span></div>
            <div><span class="text-xs text-muted">Jenis Kelamin</span><br><span class="font-semibold text-sm">{{ $employee->gender ?? '-' }}</span></div>
            <div><span class="text-xs text-muted">Alamat</span><br><span class="font-semibold text-sm">{{ $employee->address ?? '-' }}</span></div>
        </div>
    </div>

    <div class="card">
        <h4 style="margin-bottom: 1rem;">💼 Informasi Kerja</h4>
        <div class="flex flex-col gap-3">
            <div><span class="text-xs text-muted">Kode Karyawan</span><br><span class="font-semibold text-sm" style="color: var(--primary-500);">{{ $employee->employee_code }}</span></div>
            <div><span class="text-xs text-muted">Departemen</span><br><span class="font-semibold text-sm">{{ $employee->department->name ?? '-' }}</span></div>
            <div><span class="text-xs text-muted">Jabatan</span><br><span class="font-semibold text-sm">{{ $employee->position->name ?? '-' }}</span></div>
            <div><span class="text-xs text-muted">Tanggal Masuk</span><br><span class="font-semibold text-sm">{{ $employee->hire_date->format('d M Y') }}</span></div>
            <div>
                <span class="text-xs text-muted">Status</span><br>
                <span class="badge {{ $employee->employment_status === 'aktif' ? 'badge-success' : 'badge-warning' }}">{{ ucfirst($employee->employment_status) }}</span>
            </div>
        </div>
    </div>

    <div class="card">
        <h4 style="margin-bottom: 1rem;">⏰ Kehadiran Terbaru</h4>
        @forelse($employee->attendances as $att)
        <div style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
            <div class="flex justify-between items-center">
                <span class="text-sm">{{ $att->date->format('d M') }}</span>
                <span class="badge {{ $att->status === 'hadir' ? 'badge-success' : ($att->status === 'terlambat' ? 'badge-warning' : 'badge-danger') }}">
                    {{ ucfirst($att->status) }}
                </span>
            </div>
            <div class="text-xs text-muted">{{ $att->clock_in ?? '-' }} — {{ $att->clock_out ?? '-' }}</div>
        </div>
        @empty
        <p class="text-sm text-muted">Belum ada data kehadiran.</p>
        @endforelse
    </div>
</div>
@endsection
