@extends('admin.layouts.admin')
@section('title', 'Detail Pemesanan')
@section('page-title', 'Detail Pemesanan #' . $booking->booking_code)

@section('content')
<div style="margin-bottom: 24px;">
    <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-ghost btn-sm" style="border-radius: var(--radius-full);">
        <i data-lucide="arrow-left" style="width: 16px; height: 16px; display: inline-block; vertical-align: middle;"></i> 
        <span>Kembali ke Daftar Pemesanan</span>
    </a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
    {{-- Left Side: Details --}}
    <div style="display: flex; flex-direction: column; gap: 28px;">
        {{-- Trip details card --}}
        <div class="glass-card" style="padding: 32px; border-radius: var(--radius-xl); border: 1px solid var(--slate-200); box-shadow: var(--shadow-sm);">
            <h3 style="color: var(--navy-900); margin-bottom: 24px; font-size: 1.2rem; font-weight: 800; border-bottom: 1px solid var(--slate-100); padding-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="compass" style="color: var(--ocean-500); width: 22px; height: 22px;"></i>
                <span>Detail Perjalanan</span>
            </h3>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                <div>
                    <span style="font-size: 0.8rem; font-weight: 700; color: var(--slate-400); letter-spacing: 0.5px; text-transform: uppercase;">RUTE PELAYANAN</span>
                    <div style="font-weight: 800; color: var(--navy-900); font-size: 1.15rem; margin-top: 6px;">
                        {{ $booking->schedule->route->origin_port }} ({{ $booking->schedule->route->origin_code }}) → {{ $booking->schedule->route->destination_port }} ({{ $booking->schedule->route->destination_code }})
                    </div>
                </div>
                <div>
                    <span style="font-size: 0.8rem; font-weight: 700; color: var(--slate-400); letter-spacing: 0.5px; text-transform: uppercase;">ARMADA KAPAL</span>
                    <div style="font-weight: 800; color: var(--navy-900); font-size: 1.15rem; margin-top: 6px;">
                        {{ $booking->schedule->ship->name }}
                    </div>
                    <span style="font-size: 0.85rem; color: var(--ocean-600); font-weight: 600; display: block; margin-top: 2px;">Jenis: {{ $booking->schedule->ship->type }}</span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; border-top: 1px dashed var(--slate-100); padding-top: 20px;">
                <div>
                    <span style="font-size: 0.8rem; font-weight: 700; color: var(--slate-400); letter-spacing: 0.5px; text-transform: uppercase;">TANGGAL & WAKTU KEBERANGKATAN</span>
                    <div style="font-weight: 800; color: var(--navy-900); font-size: 1.05rem; margin-top: 6px;">
                        {{ $booking->schedule->departure_date->translatedFormat('l, d M Y') }}
                    </div>
                    <span style="font-size: 0.85rem; color: var(--slate-500); font-weight: 600; display: block; margin-top: 2px;">Jam Keberangkatan: {{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }} WIB</span>
                </div>
                <div>
                    <span style="font-size: 0.8rem; font-weight: 700; color: var(--slate-400); letter-spacing: 0.5px; text-transform: uppercase;">KELAS TIKET</span>
                    <div style="font-weight: 800; color: var(--navy-900); font-size: 1.05rem; margin-top: 6px; text-transform: uppercase; letter-spacing: 0.5px;">
                        @if($booking->ticket_class === 'vip')
                            <span class="badge badge-success" style="font-size: 0.8rem; padding: 4px 12px;">VIP Class</span>
                        @elseif($booking->ticket_class === 'business')
                            <span class="badge badge-warning" style="font-size: 0.8rem; padding: 4px 12px;">Bisnis Class</span>
                        @else
                            <span class="badge badge-info" style="font-size: 0.8rem; padding: 4px 12px;">Ekonomi Class</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Passengers list card --}}
        <div class="glass-card" style="padding: 32px; border-radius: var(--radius-xl); border: 1px solid var(--slate-200); box-shadow: var(--shadow-sm);">
            <h3 style="color: var(--navy-900); margin-bottom: 24px; font-size: 1.2rem; font-weight: 800; border-bottom: 1px solid var(--slate-100); padding-bottom: 14px; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="users" style="color: var(--ocean-500); width: 22px; height: 22px;"></i>
                <span>Daftar Penumpang ({{ $booking->passenger_count }} Orang)</span>
            </h3>
            
            <div style="overflow-x: auto;">
                <table class="data-table" style="font-size: 0.9rem;">
                    <thead>
                        <tr>
                            <th style="padding: 12px 16px;">No</th>
                            <th style="padding: 12px 16px;">Nama Penumpang</th>
                            <th style="padding: 12px 16px;">No. Identitas (NIK)</th>
                            <th style="padding: 12px 16px;">Kategori</th>
                            <th style="padding: 12px 16px;">No. Telp</th>
                            @if($booking->status === 'confirmed')
                                <th style="padding: 12px 16px;">Kode Tiket / QR</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($booking->passengers as $idx => $passenger)
                            <tr>
                                <td style="padding: 14px 16px;">{{ $idx + 1 }}</td>
                                <td style="padding: 14px 16px;"><strong style="color: var(--navy-900);">{{ $passenger->name }}</strong></td>
                                <td style="padding: 14px 16px; font-family: monospace; color: var(--slate-600);">{{ $passenger->nik }}</td>
                                <td style="padding: 14px 16px;"><span class="badge badge-info" style="text-transform: capitalize; padding: 4px 10px; font-size: 0.75rem;">{{ $passenger->pivot->passenger_type ?? 'Dewasa' }}</span></td>
                                <td style="padding: 14px 16px; color: var(--slate-600);">{{ $passenger->phone ?? '-' }}</td>
                                @if($booking->status === 'confirmed')
                                    <td style="padding: 14px 16px;">
                                        @php
                                            $ticket = $booking->tickets->where('passenger_id', $passenger->id)->first();
                                        @endphp
                                        @if($ticket)
                                            <div style="display: flex; gap: 6px; align-items: center; font-family: monospace; font-weight: bold; color: var(--ocean-600); font-size: 0.95rem;">
                                                <i data-lucide="qr-code" style="width: 16px; height: 16px; color: var(--ocean-500);"></i>
                                                <span>{{ $ticket->ticket_code }}</span>
                                            </div>
                                        @else
                                            <span style="color: var(--slate-400); font-style: italic;">-</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Right Side: Billing & Quick Actions --}}
    <div style="display: flex; flex-direction: column; gap: 28px;">
        <div class="glass-card" style="padding: 28px; border-radius: var(--radius-xl); border: 1px solid var(--slate-200); box-shadow: var(--shadow-sm);">
            <h3 style="font-size: 1.15rem; color: var(--navy-900); margin-bottom: 20px; font-weight: 800; border-bottom: 1px solid var(--slate-100); padding-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="user" style="color: var(--ocean-500); width: 20px; height: 20px;"></i>
                <span>Detail Pemesan</span>
            </h3>
            
            <div style="font-size: 0.9rem; display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px;">
                <div style="display: flex; flex-direction: column; gap: 2px;">
                    <span style="font-size: 0.75rem; color: var(--slate-400); font-weight: 700;">NAMA PEMESAN</span>
                    <strong style="color: var(--navy-900); font-size: 0.95rem;">{{ $booking->user->name }}</strong>
                </div>
                <div style="display: flex; flex-direction: column; gap: 2px;">
                    <span style="font-size: 0.75rem; color: var(--slate-400); font-weight: 700;">EMAIL AKTIF</span>
                    <strong style="color: var(--navy-900); font-size: 0.95rem;">{{ $booking->user->email }}</strong>
                </div>
                <div style="display: flex; flex-direction: column; gap: 2px;">
                    <span style="font-size: 0.75rem; color: var(--slate-400); font-weight: 700;">NOMOR TELEPON</span>
                    <strong style="color: var(--navy-900); font-size: 0.95rem;">{{ $booking->user->phone ?? '-' }}</strong>
                </div>
            </div>

            <div style="border-top: 1px solid var(--slate-100); padding-top: 20px; margin-top: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; margin-bottom: 14px;">
                    <span style="color: var(--slate-500); font-weight: 600;">Status Booking:</span>
                    @if($booking->status === 'confirmed')
                        <span class="badge badge-success">Lunas</span>
                    @elseif($booking->status === 'pending')
                        <span class="badge badge-warning">Menunggu</span>
                    @else
                        <span class="badge badge-danger">Batal</span>
                    @endif
                </div>

                <div style="display: flex; justify-content: space-between; align-items: flex-end; font-size: 1rem; margin-top: 16px; border-top: 1px dashed var(--slate-200); padding-top: 16px;">
                    <span style="color: var(--navy-900); font-weight: 700;">Total Pembayaran:</span>
                    <strong style="color: var(--ocean-600); font-size: 1.35rem; font-weight: 900; font-family: var(--font-heading);">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</strong>
                </div>
            </div>

            {{-- Link to payment if exists --}}
            @if($booking->payment)
                <div style="margin-top: 28px; border-top: 1px solid var(--slate-100); padding-top: 20px;">
                    <div style="font-size: 0.85rem; color: var(--slate-550); margin-bottom: 14px; line-height: 1.4; display: flex; align-items: flex-start; gap: 8px;">
                        <i data-lucide="info" style="color: var(--ocean-500); width: 18px; height: 18px; flex-shrink: 0; margin-top: 2px;"></i>
                        <span>Penumpang telah mengunggah bukti bayar transfer bank untuk diverifikasi.</span>
                    </div>
                    <a href="{{ route('admin.pembayaran.show', $booking->payment->id) }}" class="btn btn-primary btn-block btn-sm" style="border-radius: var(--radius-full); padding: 10px 20px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <i data-lucide="shield-check" style="width: 18px; height: 18px;"></i> 
                        <span>Verifikasi Pembayaran</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
