@extends('layouts.admin')
@section('title', 'Pengajuan Cuti')
@section('page-title', 'Manajemen Cuti')
@section('content')
<div class="page-header">
    <div><h2>📅 Pengajuan Cuti</h2><p class="page-desc">{{ $pendingCount }} pengajuan menunggu persetujuan</p></div>
</div>

<form class="filter-bar" method="GET">
    <select name="status" class="form-control" style="width: auto;" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
    </select>
</form>

<div class="table-container">
    <table class="table">
        <thead><tr><th>Karyawan</th><th>Tipe</th><th>Tanggal</th><th>Durasi</th><th>Alasan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($leaves as $leave)
            <tr>
                <td>
                    <div class="font-semibold text-sm">{{ $leave->employee->full_name ?? 'N/A' }}</div>
                    <div class="text-xs text-muted">{{ $leave->employee->department->name ?? '' }}</div>
                </td>
                <td class="text-sm">{{ ucfirst($leave->leave_type) }}</td>
                <td class="text-sm">{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</td>
                <td class="text-sm font-semibold">{{ $leave->duration }} hari</td>
                <td class="text-sm text-muted" style="max-width: 200px;">{{ Str::limit($leave->reason, 50) }}</td>
                <td><span class="badge {{ $leave->status === 'menunggu' ? 'badge-warning' : ($leave->status === 'disetujui' ? 'badge-success' : 'badge-danger') }}">{{ ucfirst($leave->status) }}</span></td>
                <td>
                    @if($leave->status === 'menunggu')
                    <div class="flex gap-1">
                        <form action="{{ route('admin.leaves.approve', $leave) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui cuti ini?')">✅</button>
                        </form>
                        <form action="{{ route('admin.leaves.reject', $leave) }}" method="POST" onsubmit="var reason = prompt('Alasan penolakan:'); if(!reason) return false; this.querySelector('[name=rejection_reason]').value = reason;">
                            @csrf @method('PATCH')
                            <input type="hidden" name="rejection_reason" value="">
                            <button type="submit" class="btn btn-danger btn-sm">❌</button>
                        </form>
                    </div>
                    @else
                        <span class="text-xs text-muted">{{ $leave->approver->name ?? '-' }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7"><div class="empty-state"><div class="empty-icon">📅</div><h3>Tidak ada pengajuan cuti</h3></div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $leaves->withQueryString()->links('pagination::simple-bootstrap-5') }}
@endsection
