@extends('admin.layouts.admin')
@section('title', 'Laporan Pemesanan')
@section('page-title', 'Laporan')

@section('content')
<div class="glass-card" style="padding: 20px; margin-bottom: 20px;">
    <form method="GET" action="{{ route('admin.laporan.index') }}" style="display: grid; grid-template-columns: repeat(4, 1fr) 140px; gap: 12px; align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" class="form-input" value="{{ request('start_date') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-input" value="{{ request('end_date') }}">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Rute</label>
            <select name="route_id" class="form-input">
                <option value="">Semua</option>
                @foreach($routes as $route)
                    <option value="{{ $route->id }}" @selected((string) $route->id === request('route_id'))>{{ $route->display_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Kapal</label>
            <select name="ship_id" class="form-input">
                <option value="">Semua</option>
                @foreach($ships as $ship)
                    <option value="{{ $ship->id }}" @selected((string) $ship->id === request('ship_id'))>{{ $ship->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
    </form>
</div>

<div class="admin-stats" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
    <div class="admin-stat-card blue glass-card">
        <div class="stat-title">Total Pemesanan</div>
        <div class="stat-value">{{ number_format($summary['totalBookings']) }}</div>
    </div>
    <div class="admin-stat-card green glass-card">
        <div class="stat-title">Total Pendapatan</div>
        <div class="stat-value">Rp {{ number_format($summary['totalRevenue'], 0, ',', '.') }}</div>
    </div>
    <div class="admin-stat-card purple glass-card">
        <div class="stat-title">Periode</div>
        <div class="stat-value" style="font-size: 1rem;">
            {{ request('start_date') ? request('start_date') : 'Semua' }}
            -
            {{ request('end_date') ? request('end_date') : 'Semua' }}
        </div>
    </div>
</div>

<div class="admin-table-card" style="margin-top: 20px;">
    <div class="admin-table-header">
        <h3>Daftar Pemesanan</h3>
        <a href="{{ route('admin.laporan.export', request()->query()) }}" class="btn btn-ghost btn-sm">Export CSV</a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Pengguna</th>
                <th>Rute</th>
                <th>Kapal</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td><strong>{{ $booking->booking_code }}</strong></td>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ $booking->schedule->route->display_name }}</td>
                    <td>{{ $booking->schedule->ship->name }}</td>
                    <td>{{ $booking->created_at->translatedFormat('d M Y') }}</td>
                    <td>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                    <td>
                        @if($booking->status === 'confirmed')
                            <span class="badge badge-success">Dikonfirmasi</span>
                        @elseif($booking->status === 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @else
                            <span class="badge badge-danger">Dibatalkan</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 32px; color: var(--slate-500);">Belum ada data pemesanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($bookings->hasPages())
    <div class="pagination">
        {{ $bookings->links() }}
    </div>
@endif
@endsection
