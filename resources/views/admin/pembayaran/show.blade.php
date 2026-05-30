@extends('admin.layouts.admin')
@section('title', 'Periksa Pembayaran')
@section('page-title', 'Detail Bukti Pembayaran - Booking #' . $payment->booking->booking_code)

@section('content')
<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-ghost btn-sm" style="border-radius: var(--radius-full);">
        <i data-lucide="arrow-left" style="width: 16px; height: 16px; display: inline-block; vertical-align: middle;"></i> 
        <span>Kembali ke Daftar Pembayaran</span>
    </a>
</div>

<div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 32px; align-items: start;">
    {{-- Left Side: Image Proof --}}
    <div class="glass-card" style="padding: 28px; text-align: center; border-radius: var(--radius-xl); border: 1px solid var(--slate-200); box-shadow: var(--shadow-sm);">
        <h4 style="color: var(--navy-900); margin-bottom: 20px; font-weight: 800; font-size: 1.1rem; text-align: left; display: flex; align-items: center; gap: 8px;">
            <i data-lucide="image" style="width: 20px; height: 20px; color: var(--ocean-500);"></i> 
            <span>Bukti Transfer Diunggah</span>
        </h4>
        @if($payment->proof_image_path)
            <a href="{{ asset('storage/' . $payment->proof_image_path) }}" target="_blank" title="Klik untuk memperbesar">
                <img src="{{ asset('storage/' . $payment->proof_image_path) }}" alt="Bukti Pembayaran" style="max-width: 100%; max-height: 480px; border-radius: var(--radius-md); border: 1px solid var(--slate-200); box-shadow: var(--shadow-md); transition: var(--transition);">
            </a>
            <p style="font-size: 0.8rem; color: var(--slate-500); margin-top: 14px; font-weight: 600;">* Klik pada gambar untuk melihat ukuran penuh di tab baru.</p>
        @else
            <div style="height: 320px; display: flex; flex-direction: column; align-items: center; justify-content: center; background: var(--slate-50); border-radius: var(--radius-md); border: 2px dashed var(--slate-200);">
                <i data-lucide="image-off" style="width: 48px; height: 48px; color: var(--slate-400); margin-bottom: 12px;"></i>
                <span style="color: var(--slate-500); font-weight: 600;">Gambar bukti transfer tidak ditemukan.</span>
            </div>
        @endif
    </div>

    {{-- Right Side: Transaction Info & Actions --}}
    <div style="display: flex; flex-direction: column; gap: 28px;">
        {{-- Payment Detail --}}
        <div class="glass-card" style="padding: 32px; border-radius: var(--radius-xl); border: 1px solid var(--slate-200); box-shadow: var(--shadow-sm);">
            <h3 style="color: var(--navy-900); margin-bottom: 24px; font-size: 1.2rem; font-weight: 800; border-bottom: 1px solid var(--slate-100); padding-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="credit-card" style="color: var(--ocean-500); width: 22px; height: 22px;"></i>
                <span>Detail Pengiriman</span>
            </h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; font-size: 0.9rem;">
                <div>
                    <span style="color: var(--slate-400); font-weight: 700; font-size: 0.75rem; letter-spacing: 0.5px;">NAMA PENGIRIM</span>
                    <div style="font-weight: 800; color: var(--navy-900); font-size: 1rem; margin-top: 4px;">{{ $payment->account_name }}</div>
                </div>
                <div>
                    <span style="color: var(--slate-400); font-weight: 700; font-size: 0.75rem; letter-spacing: 0.5px;">METODE PEMBAYARAN</span>
                    <div style="font-weight: 800; color: var(--navy-900); font-size: 1rem; margin-top: 4px; text-transform: uppercase;">{{ str_replace('_', ' ', $payment->method) }}</div>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px; font-size: 0.9rem; border-bottom: 1px dashed var(--slate-100); padding-bottom: 20px;">
                <div>
                    <span style="color: var(--slate-400); font-weight: 700; font-size: 0.75rem; letter-spacing: 0.5px;">NAMA BANK / APLIKASI</span>
                    <div style="font-weight: 800; color: var(--navy-900); font-size: 1rem; margin-top: 4px;">{{ $payment->bank_name }}</div>
                </div>
                <div>
                    <span style="color: var(--slate-400); font-weight: 700; font-size: 0.75rem; letter-spacing: 0.5px;">NOMOR REKENING / HP</span>
                    <div style="font-weight: 800; color: var(--navy-900); font-size: 1rem; margin-top: 4px; font-family: monospace; letter-spacing: 0.5px;">{{ $payment->account_number }}</div>
                </div>
            </div>

            <div style="padding-top: 4px;">
                <div style="display: flex; justify-content: space-between; font-size: 0.95rem; margin-bottom: 10px;">
                    <span style="color: var(--slate-500); font-weight: 600;">Rute Pelayaran:</span>
                    <span style="color: var(--navy-900); font-weight: 700;">{{ $payment->booking->schedule->route->origin_port }} → {{ $payment->booking->schedule->route->destination_port }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.95rem; margin-bottom: 10px;">
                    <span style="color: var(--slate-500); font-weight: 600;">Jumlah Penumpang:</span>
                    <span style="color: var(--navy-900); font-weight: 700;">{{ $payment->booking->passenger_count }} Orang</span>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 0.95rem; margin-bottom: 14px;">
                    <span style="color: var(--slate-500); font-weight: 600;">Status Pembayaran:</span>
                    @if($payment->status === 'verified')
                        <span class="badge badge-success">Lunas & Terbit</span>
                    @elseif($payment->status === 'rejected')
                        <span class="badge badge-danger">Ditolak</span>
                    @else
                        <span class="badge badge-warning">Perlu Verifikasi</span>
                    @endif
                </div>

                <div style="display: flex; justify-content: space-between; align-items: flex-end; font-size: 1.1rem; margin-top: 20px; border-top: 1px solid var(--slate-100); padding-top: 20px;">
                    <span style="color: var(--navy-900); font-weight: 700;">Nominal Harus Dibayar:</span>
                    <strong style="color: var(--ocean-600); font-weight: 900; font-size: 1.4rem; font-family: var(--font-heading);">Rp {{ number_format($payment->booking->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        {{-- Verification Actions --}}
        @if($payment->status === 'pending')
            <div class="glass-card" style="padding: 32px; border-radius: var(--radius-xl); border: 1px solid var(--slate-200); box-shadow: var(--shadow-sm);">
                <h3 style="color: var(--navy-900); margin-bottom: 24px; font-weight: 800; font-size: 1.15rem; display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="shield-alert" style="color: var(--ocean-500); width: 22px; height: 22px;"></i>
                    <span>Tindakan Verifikasi Operator</span>
                </h3>
                
                {{-- Verify Form --}}
                <form action="{{ route('admin.pembayaran.verify', $payment->id) }}" method="POST" style="margin-bottom: 28px;">
                    @csrf
                    <div class="form-group">
                        <label style="color: var(--slate-600); font-weight: 600;">Catatan Kelayakan / Keterangan Tambahan (Opsional)</label>
                        <textarea name="admin_notes" class="form-input" rows="2" placeholder="Contoh: Pembayaran valid sesuai nominal transfer. Tiket siap digunakan."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-block btn-lg" style="border-radius: var(--radius-full); padding: 12px 24px; display: flex; align-items: center; justify-content: center; gap: 8px; font-weight: 800; box-shadow: 0 4px 14px rgba(16,185,129,0.25);" onclick="return confirm('Apakah Anda yakin data transfer ini valid dan ingin menyetujui transaksi?')">
                        <i data-lucide="check-circle" style="width: 20px; height: 20px;"></i> Setujui & Terbitkan Tiket Resmi
                    </button>
                </form>

                <div style="border-top: 1px solid var(--slate-100); padding-top: 24px; margin-top: 24px;">
                    <h4 style="color: var(--coral-600); margin-bottom: 12px; font-size: 1rem; font-weight: 800;">Tolak Bukti Pembayaran</h4>
                    {{-- Reject Form --}}
                    <form action="{{ route('admin.pembayaran.reject', $payment->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label style="color: var(--slate-600); font-weight: 600;">Alasan Penolakan Bukti Transfer (Wajib Diisi)</label>
                            <textarea name="admin_notes" class="form-input" rows="2" required placeholder="Contoh: Gambar bukti transfer terpotong / buram / tidak terbaca nominalnya."></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger btn-block btn-sm" style="border-radius: var(--radius-full); padding: 10px 20px;" onclick="return confirm('Apakah Anda yakin ingin menolak bukti pembayaran ini?')">
                            Tolak Bukti Transfer
                        </button>
                    </form>
                </div>
            </div>
        @else
            {{-- Verified/Rejected Logs --}}
            <div class="glass-card" style="padding: 28px; border-radius: var(--radius-xl); border: 1px solid var(--slate-200); box-shadow: var(--shadow-sm);">
                <h3 style="color: var(--navy-900); margin-bottom: 20px; font-size: 1.1rem; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                    <i data-lucide="history" style="color: var(--ocean-500); width: 20px; height: 20px;"></i>
                    <span>Riwayat Pemeriksaan Sistem</span>
                </h3>
                <div style="font-size: 0.9rem; display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--slate-500); font-weight: 600;">Waktu Verifikasi:</span>
                        <strong style="color: var(--navy-900);">{{ $payment->verified_at ? $payment->verified_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--slate-500); font-weight: 600;">Diverifikasi Oleh:</span>
                        <strong style="color: var(--navy-900);">{{ $payment->verifier->name ?? 'System' }}</strong>
                    </div>
                    @if($payment->admin_notes)
                        <div style="background: var(--slate-50); border: 1px solid var(--slate-200); padding: 16px; border-radius: var(--radius-md); margin-top: 12px;">
                            <span style="color: var(--slate-400); font-size: 0.75rem; font-weight: 700; display: block; margin-bottom: 6px; letter-spacing: 0.5px;">CATATAN OPERATOR:</span>
                            <span style="color: var(--slate-700); line-height: 1.5; font-weight: 600;">{{ $payment->admin_notes }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
