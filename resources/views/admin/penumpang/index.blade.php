@extends('admin.layouts.admin')
@section('title', 'Manifest Penumpang')
@section('page-title', 'Data Penumpang')

@section('content')
<div class="glass-card" style="padding: 20px; margin-bottom: 24px;">
    <form action="{{ route('admin.penumpang.index') }}" method="GET" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">
        <div style="flex: 2; min-width: 200px;">
            <label style="font-size: 0.8rem; color: var(--slate-600); margin-bottom: 6px; display: block;">Cari Nama / NIK</label>
            <input type="text" name="search" class="form-input" placeholder="Masukkan nama atau NIK..." value="{{ request('search') }}">
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="font-size: 0.8rem; color: var(--slate-600); margin-bottom: 6px; display: block;">Kategori</label>
            <select name="type" class="form-input">
                <option value="">Semua</option>
                <option value="dewasa" {{ request('type') === 'dewasa' ? 'selected' : '' }}>Dewasa</option>
                <option value="anak" {{ request('type') === 'anak' ? 'selected' : '' }}>Anak</option>
                <option value="bayi" {{ request('type') === 'bayi' ? 'selected' : '' }}>Bayi</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="search" style="width: 16px; height: 16px;"></i> Filter</button>
            @if(request()->anyFilled(['search', 'type']))
                <a href="{{ route('admin.penumpang.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="admin-table-card">
    <div class="admin-table-header">
        <h3>Manifest Penumpang</h3>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIK</th>
                <th>No. HP</th>
                <th>Kategori</th>
                <th>Terdaftar Oleh</th>
                <th>Total Booking</th>
            </tr>
        </thead>
        <tbody>
            @forelse($passengers as $passenger)
                <tr>
                    <td><strong>{{ $passenger->name }}</strong></td>
                    <td>{{ $passenger->nik }}</td>
                    <td>{{ $passenger->phone ?? '-' }}</td>
                    <td>
                        <span class="badge badge-info" style="text-transform: capitalize;">{{ $passenger->type }}</span>
                    </td>
                    <td>{{ $passenger->user?->name ?? '-' }}</td>
                    <td>{{ $passenger->bookings_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 40px; color: var(--slate-500);">
                        Tidak ada data penumpang.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($passengers->hasPages())
    <div class="pagination">
        {{ $passengers->links() }}
    </div>
@endif
@endsection
