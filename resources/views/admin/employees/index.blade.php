@extends('layouts.admin')
@section('title', 'Karyawan')
@section('page-title', 'Manajemen Karyawan')

@section('content')
<div class="page-header">
    <div>
        <h2>👥 Data Karyawan</h2>
        <p class="page-desc">Kelola seluruh data karyawan perusahaan</p>
    </div>
    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">+ Tambah Karyawan</a>
</div>

<form class="filter-bar" method="GET">
    <div class="search-box">
        <span class="search-icon">🔍</span>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, kode, atau email...">
    </div>
    <select name="department" class="form-control" style="width: auto; min-width: 180px;" onchange="this.form.submit()">
        <option value="">Semua Departemen</option>
        @foreach($departments as $dept)
            <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
        @endforeach
    </select>
    <select name="status" class="form-control" style="width: auto; min-width: 150px;" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
        <option value="percobaan" {{ request('status') == 'percobaan' ? 'selected' : '' }}>Percobaan</option>
        <option value="resign" {{ request('status') == 'resign' ? 'selected' : '' }}>Resign</option>
        <option value="diberhentikan" {{ request('status') == 'diberhentikan' ? 'selected' : '' }}>Diberhentikan</option>
    </select>
    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
</form>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Departemen</th>
                <th>Jabatan</th>
                <th>Status</th>
                <th>Tgl Masuk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $emp)
            <tr>
                <td><span class="font-semibold" style="color: var(--primary-500);">{{ $emp->employee_code }}</span></td>
                <td>
                    <div class="flex items-center gap-3">
                        <div class="user-avatar" style="width:32px;height:32px;font-size:0.75rem;">{{ strtoupper(substr($emp->first_name,0,1).substr($emp->last_name,0,1)) }}</div>
                        <div>
                            <div class="font-semibold text-sm">{{ $emp->full_name }}</div>
                            <div class="text-xs text-muted">{{ $emp->email }}</div>
                        </div>
                    </div>
                </td>
                <td class="text-sm">{{ $emp->department->name ?? '-' }}</td>
                <td class="text-sm">{{ $emp->position->name ?? '-' }}</td>
                <td>
                    <span class="badge {{ $emp->employment_status === 'aktif' ? 'badge-success' : ($emp->employment_status === 'percobaan' ? 'badge-warning' : 'badge-danger') }}">
                        {{ ucfirst($emp->employment_status) }}
                    </span>
                </td>
                <td class="text-sm">{{ $emp->hire_date->format('d M Y') }}</td>
                <td>
                    <div class="flex gap-1">
                        <a href="{{ route('admin.employees.show', $emp) }}" class="btn btn-ghost btn-sm" title="Detail">👁️</a>
                        <a href="{{ route('admin.employees.edit', $emp) }}" class="btn btn-ghost btn-sm" title="Edit">✏️</a>
                        <form action="{{ route('admin.employees.destroy', $emp) }}" method="POST" onsubmit="return confirm('Hapus karyawan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-sm" title="Hapus">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <div class="empty-icon">👥</div>
                        <h3>Belum ada data karyawan</h3>
                        <p class="text-muted">Klik tombol "Tambah Karyawan" untuk menambahkan data karyawan baru.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $employees->withQueryString()->links('pagination::simple-bootstrap-5') }}
</div>
@endsection
