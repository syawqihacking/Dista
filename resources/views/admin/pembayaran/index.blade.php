@extends('admin.layouts.admin')
@section('title', 'Kelola Pembayaran')
@section('page-title', 'Verifikasi Pembayaran')

@section('content')
<div class="admin-table-card">
    <div class="admin-table-header">
        <h3>Bukti Pembayaran Diunggah Penumpang</h3>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Pengirim / Pengguna</th>
                <th>Metode / Pengirim</th>
                <th>Tujuan Pelayaran</th>
                <th>Total Nominal</th>
                <th>Tanggal Upload</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td><strong>{{ $payment->booking->booking_code }}</strong></td>
                    <td>
                        <div style="font-weight: 600; color: var(--navy-900);">{{ $payment->account_name }}</div>
                        <span style="font-size: 0.8rem; color: var(--slate-500);">User: {{ $payment->booking->user->name }}</span>
                    </td>
                    <td>
                        <div style="text-transform: capitalize; font-weight: 600;">{{ str_replace('_', ' ', $payment->method) }}</div>
                        <span style="font-size: 0.8rem; color: var(--slate-500);">{{ $payment->bank_name }} - {{ $payment->account_number }}</span>
                    </td>
                    <td>{{ $payment->booking->schedule->route->origin_port }} → {{ $payment->booking->schedule->route->destination_port }}</td>
                    <td><strong style="color: var(--ocean-600);">Rp{{ number_format($payment->booking->total_amount, 0, ',', '.') }}</strong></td>
                    <td>{{ $payment->created_at->translatedFormat('d M Y, H:i') }} WIB</td>
                    <td>
                        @if($payment->status === 'verified')
                            <span class="badge badge-success">Disetujui / Lunas</span>
                        @elseif($payment->status === 'rejected')
                            <span class="badge badge-danger">Ditolak</span>
                        @else
                            <span class="badge badge-warning">Perlu Verifikasi</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.pembayaran.show', $payment->id) }}" class="btn btn-primary btn-sm" style="padding: 6px 12px; font-size: 0.8rem;">
                            Periksa Slip <i data-lucide="eye" style="width: 14px; height: 14px; display: inline; vertical-align: middle;"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 40px; color: var(--slate-500);">
                        Belum ada bukti pembayaran yang masuk.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($payments->hasPages())
    <div class="pagination">
        {{ $payments->links() }}
    </div>
@endif
@endsection
