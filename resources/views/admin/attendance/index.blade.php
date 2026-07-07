@extends('layouts.admin')
@section('title', 'Kehadiran')
@section('page-title', 'Rekap Kehadiran')
@section('content')
<div class="page-header"><div><h2>⏰ Rekap Kehadiran</h2><p class="page-desc">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</p></div></div>

<div class="grid grid-4 mb-6">
    <div class="stat-card green"><div class="stat-icon">✅</div><div class="stat-value">{{ $todayStats['hadir'] }}</div><div class="stat-label">Hadir</div></div>
    <div class="stat-card orange"><div class="stat-icon">⚠️</div><div class="stat-value">{{ $todayStats['terlambat'] }}</div><div class="stat-label">Terlambat</div></div>
    <div class="stat-card rose"><div class="stat-icon">❌</div><div class="stat-value">{{ $todayStats['absen'] }}</div><div class="stat-label">Absen</div></div>
    <div class="stat-card blue"><div class="stat-icon">📅</div><div class="stat-value">{{ $todayStats['cuti'] + $todayStats['sakit'] }}</div><div class="stat-label">Cuti/Sakit</div></div>
</div>

<form class="filter-bar" method="GET">
    <div class="form-group" style="margin-bottom: 0;">
        <input type="date" name="date" class="form-control" value="{{ $date }}" onchange="this.form.submit()">
    </div>
    <select name="status" class="form-control" style="width: auto;" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="hadir" {{ request('status') == 'hadir' ? 'selected' : '' }}>Hadir</option>
        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
        <option value="absen" {{ request('status') == 'absen' ? 'selected' : '' }}>Absen</option>
        <option value="cuti" {{ request('status') == 'cuti' ? 'selected' : '' }}>Cuti</option>
        <option value="sakit" {{ request('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
    </select>
</form>

<div class="table-container">
    <table class="table">
        <thead><tr><th>Karyawan</th><th>Departemen</th><th>Clock In</th><th>Clock Out</th><th>Status</th><th>Catatan</th></tr></thead>
        <tbody>
            @forelse($attendances as $att)
            <tr>
                <td>
                    <div class="font-semibold text-sm">{{ $att->employee->full_name }}</div>
                    <div class="text-xs text-muted">{{ $att->employee->employee_code }}</div>
                </td>
                <td class="text-sm">{{ $att->employee->department->name ?? '-' }}</td>
                <td class="text-sm font-semibold">{{ $att->clock_in ?? '-' }}</td>
                <td class="text-sm">{{ $att->clock_out ?? '-' }}</td>
                <td><span class="badge {{ $att->status === 'hadir' ? 'badge-success' : ($att->status === 'terlambat' ? 'badge-warning' : 'badge-danger') }}">{{ ucfirst($att->status) }}</span></td>
                <td class="text-sm text-muted">{{ $att->notes ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">⏰</div><h3>Tidak ada data kehadiran</h3><p class="text-muted">Pilih tanggal yang berbeda.</p></div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $attendances->withQueryString()->links('pagination::simple-bootstrap-5') }}
@endsection
