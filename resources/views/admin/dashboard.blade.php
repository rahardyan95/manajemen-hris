@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
{{-- Stat Cards --}}
<div class="grid grid-4 mb-6">
    <div class="stat-card purple animate-in">
        <div class="stat-icon">👥</div>
        <div class="stat-value">{{ $totalEmployees }}</div>
        <div class="stat-label">Total Karyawan</div>
    </div>
    <div class="stat-card blue animate-in animate-delay-1">
        <div class="stat-icon">🏛️</div>
        <div class="stat-value">{{ $totalDepartments }}</div>
        <div class="stat-label">Departemen</div>
    </div>
    <div class="stat-card green animate-in animate-delay-2">
        <div class="stat-icon">✅</div>
        <div class="stat-value">{{ $todayPresent }}</div>
        <div class="stat-label">Hadir Hari Ini</div>
    </div>
    <div class="stat-card orange animate-in animate-delay-3">
        <div class="stat-icon">📋</div>
        <div class="stat-value">{{ $pendingLeaves }}</div>
        <div class="stat-label">Cuti Menunggu</div>
    </div>
</div>

<div class="grid grid-2 mb-6">
    {{-- Attendance Chart --}}
    <div class="card">
        <h4 style="margin-bottom: 1rem;">📊 Kehadiran 7 Hari Terakhir</h4>
        <canvas id="attendanceChart" height="200"></canvas>
    </div>

    {{-- Department Distribution --}}
    <div class="card">
        <h4 style="margin-bottom: 1rem;">🏛️ Distribusi Karyawan per Departemen</h4>
        <canvas id="departmentChart" height="200"></canvas>
    </div>
</div>

<div class="grid grid-2">
    {{-- Recent Leaves --}}
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <h4>📅 Pengajuan Cuti Terbaru</h4>
            <a href="{{ route('admin.leaves.index') }}" class="btn btn-ghost btn-sm">Lihat Semua →</a>
        </div>
        @forelse($recentLeaves as $leave)
        <div class="flex justify-between items-center" style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
            <div>
                <div class="font-semibold text-sm">{{ $leave->employee->full_name ?? 'N/A' }}</div>
                <div class="text-xs text-muted">{{ ucfirst($leave->leave_type) }} · {{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</div>
            </div>
            <span class="badge {{ $leave->status === 'menunggu' ? 'badge-warning' : ($leave->status === 'disetujui' ? 'badge-success' : 'badge-danger') }}">
                {{ ucfirst($leave->status) }}
            </span>
        </div>
        @empty
        <div class="empty-state">
            <p class="text-muted">Belum ada pengajuan cuti.</p>
        </div>
        @endforelse
    </div>

    {{-- Recent Announcements --}}
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <h4>📢 Pengumuman Terbaru</h4>
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-ghost btn-sm">Lihat Semua →</a>
        </div>
        @forelse($announcements as $announcement)
        <div style="padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
            <div class="flex items-center gap-2 mb-1">
                <span class="badge {{ $announcement->priority === 'urgent' ? 'badge-danger' : ($announcement->priority === 'tinggi' ? 'badge-warning' : 'badge-info') }}">
                    {{ ucfirst($announcement->priority) }}
                </span>
                <span class="text-xs text-muted">{{ $announcement->created_at->diffForHumans() }}</span>
            </div>
            <div class="font-semibold text-sm">{{ $announcement->title }}</div>
            <div class="text-xs text-muted mt-1">{{ Str::limit($announcement->content, 80) }}</div>
        </div>
        @empty
        <div class="empty-state">
            <p class="text-muted">Belum ada pengumuman.</p>
        </div>
        @endforelse
    </div>
</div>

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    // Attendance Chart
    const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(attendanceCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(array_column($attendanceChart, 'date')) !!},
            datasets: [
                {
                    label: 'Hadir',
                    data: {!! json_encode(array_column($attendanceChart, 'hadir')) !!},
                    backgroundColor: 'rgba(16, 185, 129, 0.8)',
                    borderRadius: 6,
                },
                {
                    label: 'Terlambat',
                    data: {!! json_encode(array_column($attendanceChart, 'terlambat')) !!},
                    backgroundColor: 'rgba(245, 158, 11, 0.8)',
                    borderRadius: 6,
                },
                {
                    label: 'Absen',
                    data: {!! json_encode(array_column($attendanceChart, 'absen')) !!},
                    backgroundColor: 'rgba(239, 68, 68, 0.8)',
                    borderRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            },
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Department Chart
    const deptCtx = document.getElementById('departmentChart').getContext('2d');
    new Chart(deptCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($departmentStats->pluck('name')) !!},
            datasets: [{
                data: {!! json_encode($departmentStats->pluck('employees_count')) !!},
                backgroundColor: [
                    '#6366f1', '#8b5cf6', '#3b82f6', '#06b6d4', '#10b981',
                    '#f59e0b', '#f43f5e', '#14b8a6', '#a855f7', '#ec4899'
                ],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom', labels: { padding: 12 } }
            }
        }
    });
</script>
@endsection
