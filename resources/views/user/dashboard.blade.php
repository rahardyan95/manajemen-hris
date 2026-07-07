@extends('layouts.user')
@section('title', 'Dashboard Karyawan')
@section('page-title', 'Dashboard Karyawan')

@section('content')
@if(isset($noEmployee) && $noEmployee)
    <div class="alert alert-warning">
        <span>⚠️</span>
        <span>Akun Anda belum ditautkan dengan data karyawan. Silakan hubungi Administrator.</span>
    </div>
@else
    <div class="grid grid-3 mb-6">
        <div class="card" style="background: linear-gradient(135deg, var(--primary-500), var(--primary-700)); color: white;">
            <div class="flex items-center gap-4">
                <div class="user-avatar" style="width: 64px; height: 64px; font-size: 1.5rem; background: rgba(255,255,255,0.2);">
                    {{ strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1)) }}
                </div>
                <div>
                    <h3 style="color: white; margin-bottom: 0.25rem;">{{ $employee->full_name }}</h3>
                    <p style="opacity: 0.9; font-size: 0.875rem;">{{ $employee->position->name ?? '-' }} · {{ $employee->department->name ?? '-' }}</p>
                    <p style="opacity: 0.8; font-size: 0.75rem; margin-top: 0.25rem;">{{ $employee->employee_code }}</p>
                </div>
            </div>
        </div>

        <div class="card text-center flex flex-col justify-center">
            <h4 class="text-muted mb-2">Status Kehadiran Hari Ini</h4>
            @if($todayAttendance)
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--{{ $todayAttendance->status === 'hadir' ? 'success' : 'warning' }}-500); margin-bottom: 0.5rem;">
                    {{ strtoupper($todayAttendance->status) }}
                </div>
                <div class="text-sm">
                    <span class="font-semibold">{{ $todayAttendance->clock_in ?? '--:--' }}</span>
                    <span class="text-muted mx-2">—</span>
                    <span class="font-semibold">{{ $todayAttendance->clock_out ?? '--:--' }}</span>
                </div>
            @else
                <div style="font-size: 1.5rem; font-weight: 800; color: var(--text-muted); margin-bottom: 0.5rem;">BELUM CLOCK-IN</div>
                <form action="{{ route('user.attendance.clockIn') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">Clock In Sekarang</button>
                </form>
            @endif
        </div>

        <div class="card text-center flex flex-col justify-center">
            <h4 class="text-muted mb-2">Sisa Cuti Tahunan</h4>
            <div style="font-size: 2.5rem; font-weight: 900; color: var(--accent-500); line-height: 1;">
                {{ $leaveBalance }} <span style="font-size: 1rem; font-weight: 600; color: var(--text-muted);">Hari</span>
            </div>
            @if($pendingLeaves > 0)
                <p class="text-xs text-muted mt-2">{{ $pendingLeaves }} pengajuan menunggu persetujuan</p>
            @endif
        </div>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <div class="flex justify-between items-center mb-4">
                <h4>📊 Rekap Kehadiran (Bulan Ini)</h4>
                <a href="{{ route('user.attendance.index') }}" class="btn btn-ghost btn-sm">Detail →</a>
            </div>
            <div class="grid grid-2" style="gap: 1rem;">
                <div style="background: var(--success-50); padding: 1rem; border-radius: 0.75rem; text-align: center;">
                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--success-600);">{{ $attendanceStats['hadir'] }}</div>
                    <div class="text-xs font-semibold" style="color: var(--success-600);">Hadir</div>
                </div>
                <div style="background: var(--warning-50); padding: 1rem; border-radius: 0.75rem; text-align: center;">
                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--warning-600);">{{ $attendanceStats['terlambat'] }}</div>
                    <div class="text-xs font-semibold" style="color: var(--warning-600);">Terlambat</div>
                </div>
                <div style="background: var(--danger-50); padding: 1rem; border-radius: 0.75rem; text-align: center;">
                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--danger-600);">{{ $attendanceStats['absen'] }}</div>
                    <div class="text-xs font-semibold" style="color: var(--danger-600);">Absen</div>
                </div>
                <div style="background: var(--info-50); padding: 1rem; border-radius: 0.75rem; text-align: center;">
                    <div style="font-size: 1.5rem; font-weight: 800; color: var(--info-600);">{{ $attendanceStats['cuti'] }}</div>
                    <div class="text-xs font-semibold" style="color: var(--info-600);">Cuti/Izin</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h4 class="mb-4">📢 Pengumuman Terbaru</h4>
            @forelse($announcements as $announcement)
            <div style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                <div class="flex items-center gap-2 mb-1">
                    <span class="badge {{ $announcement->priority === 'urgent' ? 'badge-danger' : ($announcement->priority === 'tinggi' ? 'badge-warning' : 'badge-info') }}">
                        {{ ucfirst($announcement->priority) }}
                    </span>
                    <span class="text-xs text-muted">{{ $announcement->published_at->diffForHumans() }}</span>
                </div>
                <div class="font-semibold text-sm">{{ $announcement->title }}</div>
                <div class="text-xs text-muted mt-1">{{ Str::limit($announcement->content, 100) }}</div>
            </div>
            @empty
            <div class="empty-state" style="padding: 1.5rem;">
                <p class="text-muted">Tidak ada pengumuman terbaru.</p>
            </div>
            @endforelse
        </div>
    </div>
@endif
@endsection
