@extends('admin.layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('content')

{{-- STAT CARDS --}}
<div class="admin-stats">
    <div class="admin-stat-card blue glass-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-title">Total Pemesanan</div>
                <div class="stat-value">{{ number_format($stats['totalBookings']) }}</div>
            </div>
            <div style="background: var(--ocean-50); color: var(--ocean-500); width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(6,182,212,0.1);">
                <i data-lucide="ticket" style="width: 22px; height: 22px;"></i>
            </div>
        </div>
    </div>
    
    <div class="admin-stat-card green glass-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-title">Total Pendapatan</div>
                <div class="stat-value">Rp {{ number_format($stats['totalRevenue'], 0, ',', '.') }}</div>
            </div>
            <div style="background: var(--emerald-50); color: var(--emerald-500); width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(16,185,129,0.1);">
                <i data-lucide="wallet" style="width: 22px; height: 22px;"></i>
            </div>
        </div>
    </div>
    
    <div class="admin-stat-card purple glass-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-title">Rute Penyeberangan</div>
                <div class="stat-value">{{ $stats['activeRoutes'] }} Rute</div>
            </div>
            <div style="background: rgba(139,92,246,0.05); color: #8b5cf6; width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(139,92,246,0.1);">
                <i data-lucide="navigation" style="width: 22px; height: 22px;"></i>
            </div>
        </div>
    </div>
    
    <div class="admin-stat-card amber glass-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <div class="stat-title">Penumpang Hari Ini</div>
                <div class="stat-value">{{ $stats['passengersToday'] }} Orang</div>
            </div>
            <div style="background: var(--amber-50); color: var(--amber-500); width: 44px; height: 44px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(245,158,11,0.1);">
                <i data-lucide="users" style="width: 22px; height: 22px;"></i>
            </div>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:28px; margin-bottom:32px;">
    {{-- PENDING PAYMENTS ALERT --}}
    @if($pendingPayments > 0)
    <div class="glass-card" style="padding:28px; border-left:5px solid var(--amber-500); border-radius: var(--radius-xl); box-shadow: var(--shadow-sm); display: flex; flex-direction: column; justify-content: space-between;">
        <div>
            <h3 style="font-size:1.15rem; margin-bottom:10px; font-weight: 800; color: var(--navy-900); display: flex; align-items: center; gap: 8px;">
                <i data-lucide="alert-circle" style="color:var(--amber-500); width: 22px; height: 22px;"></i> 
                <span>Pembayaran Menunggu Verifikasi</span>
            </h3>
            <p style="color:var(--slate-600); font-size:.95rem; line-height: 1.5;">Terdapat <strong style="color:var(--amber-600)">{{ $pendingPayments }}</strong> transaksi pembayaran tiket yang telah diunggah oleh penumpang dan memerlukan verifikasi persetujuan manual Anda.</p>
        </div>
        <div style="margin-top: 20px;">
            <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-primary btn-sm" style="border-radius: var(--radius-full); padding: 10px 24px;">Verifikasi Pembayaran</a>
        </div>
    </div>
    @else
    <div class="glass-card" style="padding:28px; border-left:5px solid var(--emerald-500); border-radius: var(--radius-xl); box-shadow: var(--shadow-sm); display: flex; align-items: center; gap: 16px;">
        <div style="width: 48px; height: 48px; border-radius: 50%; background: var(--emerald-100); color: var(--emerald-500); display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i data-lucide="check-circle" style="width: 24px; height: 24px;"></i>
        </div>
        <div>
            <h3 style="font-size:1.1rem; font-weight: 800; color: var(--navy-900); margin-bottom: 4px;">Semua Pembayaran Beres!</h3>
            <p style="color:var(--slate-500); font-size:.9rem;">Tidak ada antrean verifikasi pembayaran bukti transfer saat ini.</p>
        </div>
    </div>
    @endif

    {{-- BOOKINGS BY SHIP --}}
    <div class="glass-card" style="padding:28px; border-radius: var(--radius-xl); box-shadow: var(--shadow-sm);">
        <h3 style="font-size:1.15rem; margin-bottom:20px; font-weight: 800; color: var(--navy-900); display: flex; align-items: center; gap: 8px;">
            <i data-lucide="compass" style="color: var(--ocean-500); width: 22px; height: 22px;"></i>
            <span>Pemesanan Tiket Per Kapal</span>
        </h3>
        <div style="display: flex; flex-direction: column; gap: 12px;">
            @forelse($bookingsByShip as $ship)
            <div style="display:flex; justify-content:space-between; align-items: center; padding: 10px 0; border-bottom:1px solid var(--slate-100);">
                <span style="font-size:.95rem; font-weight: 600; color: var(--slate-700);">{{ $ship->name }}</span>
                <span class="badge badge-info" style="font-weight: 800;">{{ $ship->total }} Tiket</span>
            </div>
            @empty
            <p style="color:var(--slate-500); font-size:.95rem; text-align: center; padding: 20px 0;">Belum ada kontribusi data pemesanan.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- RECENT BOOKINGS --}}
<div class="admin-table-card" style="border-radius: var(--radius-xl); box-shadow: var(--shadow-sm);">
    <div class="admin-table-header" style="padding: 24px 32px; border-bottom: 1px solid var(--slate-200);">
        <h3 style="font-size:1.2rem; font-weight: 800; color: var(--navy-900); display: flex; align-items: center; gap: 8px;">
            <i data-lucide="history" style="color: var(--ocean-500); width: 22px; height: 22px;"></i>
            <span>Pemesanan Tiket Terbaru</span>
        </h3>
        <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-ghost btn-sm" style="border-radius: var(--radius-full); padding: 8px 18px;">Lihat Semua</a>
    </div>
    <div style="overflow-x: auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode Pemesanan</th>
                    <th>Nama Penumpang</th>
                    <th>Rute Pelayaran</th>
                    <th>Tanggal Booking</th>
                    <th>Total Bayar</th>
                    <th>Status Tiket</th>
                </tr>
            </thead>
            <tbody>
            @forelse($recentBookings as $booking)
            <tr>
                <td><strong style="color: var(--navy-900); letter-spacing: 0.5px;">{{ $booking->booking_code }}</strong></td>
                <td style="font-weight: 600; color: var(--slate-800);">{{ $booking->user->name }}</td>
                <td>
                    <div style="font-weight: 600; color: var(--slate-700);">{{ $booking->schedule->route->origin_code }} → {{ $booking->schedule->route->destination_code }}</div>
                    <span style="font-size: 0.75rem; color: var(--slate-400); display: block; margin-top: 2px;">{{ $booking->schedule->ship->name }}</span>
                </td>
                <td>{{ $booking->created_at->translatedFormat('d M Y, H:i') }} WIB</td>
                <td style="font-weight: 700; color: var(--ocean-600);">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                <td>
                    @if($booking->status === 'confirmed')
                        <span class="badge badge-success">Aktif</span>
                    @elseif($booking->status === 'pending')
                        <span class="badge badge-warning">Pending</span>
                    @else
                        <span class="badge badge-danger">Batal</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:48px; color:var(--slate-500);">
                    <i data-lucide="inbox" style="width: 48px; height: 48px; margin: 0 auto 12px; color: var(--slate-400); display: block;"></i>
                    Belum ada data pemesanan yang masuk ke sistem.
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
