@extends('admin.layouts.admin')
@section('title', 'Kelola Pengguna')
@section('page-title', 'Pengguna')

@section('content')
<div class="glass-card" style="padding: 20px; margin-bottom: 20px;">
    <form method="GET" action="{{ route('admin.pengguna.index') }}" style="display: grid; grid-template-columns: 1fr 200px 140px; gap: 12px; align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Cari Nama / Email</label>
            <input type="text" name="search" class="form-input" value="{{ request('search') }}" placeholder="Contoh: ahmad@example.com">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Role</label>
            <select name="role" class="form-input">
                <option value="">Semua</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="user" @selected(request('role') === 'user')>User</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </form>
</div>

<div class="admin-table-card">
    <div class="admin-table-header">
        <h3>Daftar Pengguna</h3>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Role</th>
                <th>Pemesanan</th>
                <th>Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td><strong>{{ $user->name }}</strong></td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge badge-info">Admin</span>
                        @else
                            <span class="badge badge-success">User</span>
                        @endif
                    </td>
                    <td>{{ $user->bookings_count }}</td>
                    <td>{{ $user->created_at->translatedFormat('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 32px; color: var(--slate-500);">Belum ada pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($users->hasPages())
    <div class="pagination">
        {{ $users->links() }}
    </div>
@endif
@endsection
