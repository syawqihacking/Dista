@extends('layouts.app')
@section('title', 'Pemesanan Sukses - PT Sumekar')

@section('content')
<section class="section" style="min-height: calc(100vh - 200px); display: flex; align-items: center;">
    <div class="section-inner" style="max-width: 600px; text-align: center;">
        <div class="glass-card" style="padding: 48px 32px;">
            {{-- Success Icon --}}
            <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(16,185,129,0.15); color: var(--emerald-500); display: flex; align-items: center; justify-content: center; margin: 0 auto 24px;">
                <i data-lucide="check-circle" style="width: 48px; height: 48px;"></i>
            </div>

            <h1 style="font-size: 2rem; color: var(--navy-900); margin-bottom: 12px;">Pemesanan Berhasil dikirim!</h1>
            <p style="color: var(--slate-600); font-size: 0.95rem; line-height: 1.6; margin-bottom: 32px;">
                Terima kasih telah memesan tiket kapal PT Sumekar. Bukti pembayaran Anda telah dikirim dan sedang dalam proses verifikasi oleh tim administrasi kami.
            </p>

            {{-- Summary Card --}}
            <div style="background: #F8FAFC; border: 1px solid var(--slate-200); border-radius: var(--radius-md); padding: 20px; text-align: left; margin-bottom: 32px;">
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--slate-200); padding-bottom: 12px; margin-bottom: 12px;">
                    <span style="color: var(--slate-500); font-size: 0.85rem;">Kode Pemesanan</span>
                    <strong style="color: var(--navy-900); font-size: 1rem; letter-spacing: 0.5px;">{{ $booking->booking_code }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--slate-200); padding-bottom: 12px; margin-bottom: 12px;">
                    <span style="color: var(--slate-500); font-size: 0.85rem;">Status Verifikasi</span>
                    @if($booking->status === 'confirmed')
                        <span class="badge badge-success">Diverifikasi & Aktif</span>
                    @else
                        <span class="badge badge-warning">Menunggu Verifikasi</span>
                    @endif
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: var(--slate-500); font-size: 0.85rem;">Total Tagihan</span>
                    <strong style="color: var(--ocean-600); font-size: 1.05rem;">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>

            <div style="display: flex; gap: 16px; justify-content: center;">
                <a href="{{ route('riwayat') }}" class="btn btn-primary">
                    <i data-lucide="history" style="width: 18px; height: 18px;"></i> Lihat Riwayat Pemesanan
                </a>
                <a href="{{ route('home') }}" class="btn btn-ghost">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
