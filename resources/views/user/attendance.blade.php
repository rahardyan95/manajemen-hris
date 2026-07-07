@extends('layouts.user')
@section('title', 'Kehadiran')
@section('page-title', 'Kehadiran')

@section('content')
<div class="page-header">
    <div>
        <h2>⏰ Rekap Kehadiran</h2>
        <p class="page-desc">Catatan kehadiran dan presensi harian Anda</p>
    </div>
</div>

<div class="grid grid-2 mb-6">
    <div class="card text-center flex flex-col justify-center items-center gap-4" style="padding: 3rem 1.5rem;">
        @if($todayAttendance)
            @if(!$todayAttendance->clock_out)
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--success-500);">SEDANG BEKERJA</div>
                <div class="text-sm text-muted">Clock in pada: <strong>{{ $todayAttendance->clock_in }}</strong></div>
                <form action="{{ route('user.attendance.clockOut') }}" method="POST" class="w-full max-w-xs mt-2">
                    @csrf
                    <button type="submit" class="btn btn-warning btn-lg w-full justify-center">Clock Out Sekarang</button>
                </form>
            @else
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--text-muted);">SELESAI BEKERJA</div>
                <div class="text-sm text-muted">Clock in: <strong>{{ $todayAttendance->clock_in }}</strong></div>
                <div class="text-sm text-muted">Clock out: <strong>{{ $todayAttendance->clock_out }}</strong></div>
            @endif
        @else
            <div style="font-size: 1.5rem; font-weight: 800; color: var(--text-muted);">BELUM CLOCK-IN</div>
            <p class="text-sm text-muted">Catat kehadiran Anda untuk hari ini.</p>
            <form action="{{ route('user.attendance.clockIn') }}" method="POST" class="w-full max-w-xs mt-2">
                @csrf
                <button type="submit" class="btn btn-primary btn-lg w-full justify-center">Clock In Sekarang</button>
            </form>
        @endif
    </div>

    <div class="card">
        <h4 class="mb-4">Filter Riwayat</h4>
        <form method="GET" class="flex flex-col gap-4">
            <div class="form-group mb-0">
                <label class="form-label">Bulan</label>
                <select name="month" class="form-control" onchange="this.form.submit()">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="form-group mb-0">
                <label class="form-label">Tahun</label>
                <select name="year" class="form-control" onchange="this.form.submit()">
                    @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                        <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
        </form>
    </div>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Clock In</th>
                <th>Clock Out</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $att)
            <tr>
                <td class="font-semibold">{{ $att->date->translatedFormat('l, d M Y') }}</td>
                <td>
                    <span class="badge {{ $att->status === 'hadir' ? 'badge-success' : ($att->status === 'terlambat' ? 'badge-warning' : 'badge-danger') }}">
                        {{ ucfirst($att->status) }}
                    </span>
                </td>
                <td class="font-semibold">{{ $att->clock_in ?? '--:--' }}</td>
                <td class="font-semibold">{{ $att->clock_out ?? '--:--' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4">
                    <div class="empty-state">
                        <div class="empty-icon">⏰</div>
                        <h3>Tidak ada data kehadiran</h3>
                        <p class="text-muted">Pilih bulan dan tahun yang berbeda.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
