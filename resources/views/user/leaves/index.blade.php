@extends('layouts.user')
@section('title', 'Cuti Saya')
@section('page-title', 'Pengajuan Cuti')

@section('content')
<div class="page-header">
    <div>
        <h2>📅 Cuti Saya</h2>
        <p class="page-desc">Sisa cuti tahunan: <strong style="color: var(--primary-500);">{{ $leaveBalance }} Hari</strong></p>
    </div>
    <a href="{{ route('user.leaves.create') }}" class="btn btn-primary">+ Ajukan Cuti Baru</a>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Tipe Cuti</th>
                <th>Tanggal</th>
                <th>Durasi</th>
                <th>Status</th>
                <th>Disetujui Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse($leaves as $leave)
            <tr>
                <td class="font-semibold">{{ ucfirst($leave->leave_type) }}</td>
                <td class="text-sm">{{ $leave->start_date->translatedFormat('d M Y') }} - {{ $leave->end_date->translatedFormat('d M Y') }}</td>
                <td class="font-semibold">{{ $leave->duration }} hari</td>
                <td>
                    <span class="badge {{ $leave->status === 'menunggu' ? 'badge-warning' : ($leave->status === 'disetujui' ? 'badge-success' : 'badge-danger') }}">
                        {{ ucfirst($leave->status) }}
                    </span>
                    @if($leave->status === 'ditolak' && $leave->rejection_reason)
                        <div class="text-xs text-muted mt-1" style="max-width: 200px;">Alasan: {{ $leave->rejection_reason }}</div>
                    @endif
                </td>
                <td class="text-sm">{{ $leave->approver->name ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <h3>Belum ada pengajuan cuti</h3>
                        <p class="text-muted">Klik "Ajukan Cuti Baru" untuk mulai mengajukan cuti.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $leaves->links('pagination::simple-bootstrap-5') }}
</div>
@endsection
