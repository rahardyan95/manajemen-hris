@extends('layouts.admin')
@section('title', 'Departemen')
@section('page-title', 'Manajemen Departemen')
@section('content')
<div class="page-header">
    <div><h2>🏛️ Data Departemen</h2><p class="page-desc">Kelola departemen perusahaan</p></div>
    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">+ Tambah Departemen</a>
</div>
<div class="table-container">
    <table class="table">
        <thead><tr><th>Kode</th><th>Nama</th><th>Jumlah Jabatan</th><th>Jumlah Karyawan</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($departments as $dept)
            <tr>
                <td><span class="font-semibold" style="color: var(--primary-500);">{{ $dept->code }}</span></td>
                <td class="font-semibold">{{ $dept->name }}</td>
                <td>{{ $dept->positions_count }}</td>
                <td>{{ $dept->employees_count }}</td>
                <td><span class="badge {{ $dept->is_active ? 'badge-success' : 'badge-danger' }}">{{ $dept->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td>
                    <div class="flex gap-1">
                        <a href="{{ route('admin.departments.edit', $dept) }}" class="btn btn-ghost btn-sm">✏️</a>
                        <form action="{{ route('admin.departments.destroy', $dept) }}" method="POST" onsubmit="return confirm('Hapus departemen ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">🏛️</div><h3>Belum ada departemen</h3></div></td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $departments->links('pagination::simple-bootstrap-5') }}
@endsection
