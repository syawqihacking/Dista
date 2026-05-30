@extends('admin.layouts.admin')
@section('title', 'Kelola Pemesanan')
@section('page-title', 'Daftar Pemesanan')

@section('content')
{{-- Filter/Search card --}}
<div class="glass-card" style="padding: 20px; margin-bottom: 24px;">
    <form action="{{ route('admin.pemesanan.index') }}" method="GET" style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">
        <div style="flex: 2; min-width: 200px;">
            <label style="font-size: 0.8rem; color: var(--slate-600); margin-bottom: 6px; display: block;">Cari Kode Pemesanan</label>
            <input type="text" name="search" class="form-input" placeholder="Masukkan kode booking..." value="{{ request('search') }}">
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="font-size: 0.8rem; color: var(--slate-600); margin-bottom: 6px; display: block;">Status Pemesanan</label>
            <select name="status" class="form-input">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Dikonfirmasi</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary btn-sm"><i data-lucide="search" style="width: 16px; height: 16px;"></i> Filter</button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-ghost btn-sm">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="admin-table-card">
    <div class="admin-table-header">
        <h3>Semua Transaksi Pemesanan Tiket</h3>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Pengguna</th>
                <th>Rute Pelayaran</th>
                <th>Tanggal Keberangkatan</th>
                <th>Jumlah Penumpang</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td><strong>{{ $booking->booking_code }}</strong></td>
                    <td>
                        <div style="font-weight: 600; color: var(--navy-900);">{{ $booking->user->name }}</div>
                        <span style="font-size: 0.8rem; color: var(--slate-500);">{{ $booking->user->email }}</span>
                    </td>
                    <td>{{ $booking->schedule->route->origin_port }} → {{ $booking->schedule->route->destination_port }}</td>
                    <td>
                        <div>{{ $booking->schedule->departure_date->translatedFormat('d M Y') }}</div>
                        <span style="font-size: 0.8rem; color: var(--slate-500);">{{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }} WIB</span>
                    </td>
                    <td>{{ $booking->passenger_count }} Orang</td>
                    <td><strong>Rp{{ number_format($booking->total_amount, 0, ',', '.') }}</strong></td>
                    <td>
                        @if($booking->status === 'confirmed')
                            <span class="badge badge-success">Diverifikasi</span>
                        @elseif($booking->status === 'pending')
                            @if($booking->payment)
                                <span class="badge badge-warning">Ada Bukti Bayar</span>
                            @else
                                <span class="badge badge-danger">Belum Bayar</span>
                            @endif
                        @else
                            <span class="badge badge-danger">Batal</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.pemesanan.show', $booking->id) }}" class="btn btn-ghost btn-sm" style="padding: 6px 12px; font-size: 0.8rem;">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: var(--slate-500);">
                        Tidak ada transaksi pemesanan ditemukan.
                    </td>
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
