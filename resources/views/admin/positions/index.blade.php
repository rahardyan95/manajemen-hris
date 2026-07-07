@extends('layouts.admin')
@section('title', 'Jabatan')
@section('page-title', 'Manajemen Jabatan')
@section('content')
<div class="page-header"><div><h2>💼 Data Jabatan</h2></div><a href="{{ route('admin.positions.create') }}" class="btn btn-primary">+ Tambah Jabatan</a></div>
<div class="table-container">
    <table class="table">
        <thead><tr><th>Nama Jabatan</th><th>Departemen</th><th>Level</th><th>Jumlah Karyawan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($positions as $pos)
            <tr>
                <td class="font-semibold">{{ $pos->name }}</td>
                <td class="text-sm">{{ $pos->department->name ?? '-' }}</td>
                <td class="text-sm">{{ $pos->level ?? '-' }}</td>
                <td>{{ $pos->employees_count }}</td>
                <td><span class="badge {{ $pos->is_active ? 'badge-success' : 'badge-danger' }}">{{ $pos->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td>
                    <div class="flex gap-1">
                        <a href="{{ route('admin.positions.edit', $pos) }}" class="btn btn-ghost btn-sm">✏️</a>
                        <form action="{{ route('admin.positions.destroy', $pos) }}" method="POST" onsubmit="return confirm('Hapus jabatan ini?')">@csrf @method('DELETE')<button type="submit" class="btn btn-ghost btn-sm">🗑️</button></form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">💼</div><h3>Belum ada jabatan</h3></div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $positions->links('pagination::simple-bootstrap-5') }}
@endsection
