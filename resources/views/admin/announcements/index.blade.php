@extends('layouts.admin')
@section('title', 'Pengumuman')
@section('page-title', 'Manajemen Pengumuman')
@section('content')
<div class="page-header"><div><h2>📢 Pengumuman</h2></div><a href="{{ route('admin.announcements.create') }}" class="btn btn-primary">+ Buat Pengumuman</a></div>
<div class="table-container">
    <table class="table">
        <thead><tr><th>Judul</th><th>Prioritas</th><th>Penulis</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($announcements as $ann)
            <tr>
                <td class="font-semibold">{{ $ann->title }}</td>
                <td><span class="badge {{ $ann->priority === 'urgent' ? 'badge-danger' : ($ann->priority === 'tinggi' ? 'badge-warning' : ($ann->priority === 'sedang' ? 'badge-info' : 'badge-primary')) }}">{{ ucfirst($ann->priority) }}</span></td>
                <td class="text-sm">{{ $ann->author->name ?? '-' }}</td>
                <td><span class="badge {{ $ann->is_active ? 'badge-success' : 'badge-danger' }}">{{ $ann->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="text-sm text-muted">{{ $ann->created_at->format('d M Y') }}</td>
                <td>
                    <div class="flex gap-1">
                        <a href="{{ route('admin.announcements.edit', $ann) }}" class="btn btn-ghost btn-sm">✏️</a>
                        <form action="{{ route('admin.announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">@csrf @method('DELETE')<button type="submit" class="btn btn-ghost btn-sm">🗑️</button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">📢</div><h3>Belum ada pengumuman</h3></div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $announcements->links('pagination::simple-bootstrap-5') }}
@endsection
