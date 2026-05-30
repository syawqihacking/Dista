@extends('layouts.app')
@section('title', 'Riwayat Pemesanan Tiket - PT Sumekar')

@section('content')
<section class="section" style="min-height: calc(100vh - 250px);">
    <div class="section-inner" style="max-width: 1000px;">
        <h1 style="font-size: 2.2rem; color: var(--navy-900); margin-bottom: 8px;">Riwayat Pemesanan</h1>
        <p style="color: var(--slate-500); margin-bottom: 32px;">Pantau status pemesanan, unggah bukti pembayaran, dan akses e-tiket keberangkatan Anda di sini.</p>

        @forelse($bookings as $booking)
            <div class="glass-card" style="padding: 24px; margin-bottom: 20px; display: flex; flex-direction: column; gap: 16px;">
                {{-- Header Row --}}
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--glass-border); padding-bottom: 12px; flex-wrap: wrap; gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <span style="font-size: 0.8rem; color: var(--slate-500);">KODE PEMESANAN</span>
                        <strong style="color: var(--navy-900); font-size: 1.1rem; letter-spacing: 0.5px;">{{ $booking->booking_code }}</strong>
                        <span style="font-size: 0.8rem; color: var(--slate-500);">| Dibuat: {{ $booking->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                    </div>
                    <div>
                        @if($booking->status === 'confirmed')
                            <span class="badge badge-success">Diverifikasi (Aktif)</span>
                        @elseif($booking->status === 'pending')
                            @if($booking->payment)
                                <span class="badge badge-warning">Menunggu Verifikasi</span>
                            @else
                                <span class="badge badge-warning">Belum Bayar</span>
                            @endif
                        @else
                            <span class="badge badge-danger">Batal / Ditolak</span>
                        @endif
                    </div>
                </div>

                {{-- Detail Row --}}
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: center;">
                    <div>
                        <div style="font-weight: 700; color: var(--navy-900); font-size: 1.15rem; margin-bottom: 6px;">
                            {{ $booking->schedule->route->origin_port }} → {{ $booking->schedule->route->destination_port }}
                        </div>
                        <div style="display: flex; gap: 16px; font-size: 0.85rem; color: var(--slate-600); flex-wrap: wrap;">
                            <span>Armada: <strong>{{ $booking->schedule->ship->name }}</strong></span>
                            <span>Keberangkatan: <strong>{{ $booking->schedule->departure_date->translatedFormat('d M Y') }} ({{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }} WIB)</strong></span>
                            <span>Kelas: <strong style="text-transform: capitalize;">{{ $booking->ticket_class }}</strong></span>
                            <span>Jumlah: <strong>{{ $booking->passenger_count }} Penumpang</strong></span>
                        </div>

                        {{-- Passenger Names --}}
                        <div style="margin-top: 12px; font-size: 0.8rem; color: var(--slate-500);">
                            Penumpang: 
                            @foreach($booking->passengers as $passenger)
                                <span>{{ $passenger->name }} ({{ $passenger->nik }}){{ !$loop->last ? ', ' : '' }}</span>
                            @endforeach
                        </div>
                    </div>

                    {{-- Actions / Pricing --}}
                    <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end; gap: 10px;">
                        <div>
                            <span style="font-size: 0.8rem; color: var(--slate-500);">Total Harga</span>
                            <div style="font-size: 1.25rem; font-weight: 800; color: var(--ocean-500);">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</div>
                        </div>

                        @if($booking->status === 'pending')
                            @if(!$booking->payment)
                                <a href="{{ route('pemesanan.pembayaran', $booking->booking_code) }}" class="btn btn-primary btn-sm" style="border-radius: var(--radius-full);">
                                    <i data-lucide="credit-card" style="width: 14px; height: 14px;"></i> Bayar Sekarang
                                </a>
                            @else
                                <span style="font-size: 0.8rem; color: var(--slate-500);"><i data-lucide="clock" style="width: 14px; height: 14px; display: inline-block; vertical-align: middle;"></i> Sedang Diverifikasi</span>
                            @endif
                        @elseif($booking->status === 'confirmed')
                            {{-- E-Tickets QR/Code Display area --}}
                            <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 6px; width: 100%;">
                                <div style="font-size: 0.75rem; color: var(--emerald-500); font-weight: 700; margin-bottom: 2px;">E-Tiket Siap Digunakan (Klik untuk Cetak):</div>
                                @foreach($booking->tickets as $ticket)
                                    @php
                                        $bookingPassenger = $booking->passengers->firstWhere('id', $ticket->passenger_id);
                                        $seatNumber = $bookingPassenger ? $bookingPassenger->pivot->seat_number : '-';
                                    @endphp
                                    <button type="button" 
                                            class="btn-ticket-badge" 
                                            onclick="showBoardingPass('{{ $ticket->ticket_code }}', '{{ $ticket->passenger->name }}', '{{ $ticket->passenger->nik }}', '{{ $booking->schedule->route->origin_port }}', '{{ $booking->schedule->route->destination_port }}', '{{ $booking->schedule->ship->name }}', '{{ $booking->schedule->departure_date->translatedFormat('d M Y') }}', '{{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('H:i') }}', '{{ ucfirst($booking->ticket_class) }}', '{{ $seatNumber }}')">
                                        <i data-lucide="qr-code" style="width: 14px; height: 14px; color: var(--ocean-500);"></i>
                                        <strong style="color: var(--navy-900);">{{ $ticket->ticket_code }}</strong>
                                        <span style="color: var(--slate-500);">({{ $ticket->passenger->name }})</span>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="glass-card" style="padding: 60px 20px; text-align: center;">
                <i data-lucide="ticket-x" style="width: 48px; height: 48px; margin: 0 auto 16px; color: var(--slate-400); display: block;"></i>
                <div style="font-weight: 600; font-size: 1.1rem; color: var(--navy-900);">Belum Ada Riwayat Pemesanan</div>
                <p style="font-size: 0.9rem; color: var(--slate-500); margin-top: 4px; margin-bottom: 20px;">Anda belum melakukan pemesanan tiket apa pun.</p>
                <a href="{{ route('jadwal.index') }}" class="btn btn-primary btn-sm">Cari Jadwal Kapal</a>
            </div>
        @endforelse
    </div>
</section>

{{-- Boarding Pass Modal --}}
<div id="boardingPassModal" class="ticket-modal" onclick="closeBoardingPass(event)">
    <div class="boarding-pass" onclick="event.stopPropagation()">
        <div class="boarding-pass-header">
            <div style="display: flex; align-items: center; gap: 8px;">
                <i data-lucide="ship" style="width: 20px; height: 20px; color: var(--ocean-500);"></i>
                <strong style="color: var(--white); font-size: 1.05rem; letter-spacing: 0.5px;">BOARDING PASS</strong>
            </div>
            <span style="font-size: 0.75rem; color: var(--slate-300); background: rgba(255,255,255,0.08); padding: 4px 8px; border-radius: var(--radius-sm); font-family: monospace;" id="modalTicketCodeHeader">TKT-XXXXXX</span>
        </div>
        
        <div class="boarding-pass-body">
            {{-- Route Header --}}
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; background: rgba(255,255,255,0.02); padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid rgba(255,255,255,0.1);">
                <div>
                    <div style="font-size: 0.75rem; color: var(--slate-400);">DARI</div>
                    <strong style="font-size: 1.2rem; color: var(--white);" id="modalOrigin">SUMENEP</strong>
                </div>
                <div style="text-align: center; color: var(--ocean-500);">
                    <i data-lucide="arrow-right" style="width: 20px; height: 20px;"></i>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 0.75rem; color: var(--slate-400);">KE</div>
                    <strong style="font-size: 1.2rem; color: var(--white);" id="modalDestination">KANGEAN</strong>
                </div>
            </div>

            {{-- Ship & Details --}}
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; font-size: 0.85rem;">
                <div>
                    <div style="color: var(--slate-400); margin-bottom: 2px;">KAPAL</div>
                    <strong style="color: var(--white);" id="modalShipName">KM Sabuk Nusantara 92</strong>
                </div>
                <div>
                    <div style="color: var(--slate-400); margin-bottom: 2px;">TANGGAL KEBERANGKATAN</div>
                    <strong style="color: var(--white);" id="modalDepartureDate">29 May 2026</strong>
                </div>
                <div>
                    <div style="color: var(--slate-400); margin-bottom: 2px;">JAM KEBERANGKATAN</div>
                    <strong style="color: var(--white);" id="modalDepartureTime">08:00 WIB</strong>
                </div>
                <div>
                    <div style="color: var(--slate-400); margin-bottom: 2px;">KELAS & KURSI</div>
                    <strong style="color: var(--ocean-300);" id="modalClassSeat">Ekonomi - Kursi 12B</strong>
                </div>
            </div>

            {{-- Passenger details and QR Code side-by-side --}}
            <div style="display: grid; grid-template-columns: 1fr 120px; gap: 16px; align-items: center; border-top: 1px dashed rgba(255,255,255,0.1); padding-top: 20px;">
                <div>
                    <div style="color: var(--slate-400); font-size: 0.8rem; margin-bottom: 2px;">NAMA PENUMPANG</div>
                    <strong style="color: var(--white); font-size: 1.1rem; display: block; margin-bottom: 8px;" id="modalPassengerName">Ahmad Fauzi</strong>
                    
                    <div style="color: var(--slate-400); font-size: 0.8rem; margin-bottom: 2px;">NIK / IDENTITAS</div>
                    <span style="color: var(--slate-300); font-size: 0.9rem;" id="modalPassengerNik">1234567890123456</span>
                </div>
                <div style="text-align: center; background: white; padding: 8px; border-radius: var(--radius-md); width: 120px; height: 120px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(0,0,0,0.3);">
                    <img id="modalQrImage" src="" alt="QR Code" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
            </div>
        </div>

        <div class="boarding-pass-footer">
            <button type="button" class="btn btn-ghost btn-sm btn-close-modal" style="color: var(--slate-300); border-color: rgba(255,255,255,0.2);" onclick="document.getElementById('boardingPassModal').classList.remove('active')">Tutup</button>
            <button type="button" class="btn btn-primary btn-sm btn-print" style="border-radius: var(--radius-full);"><i data-lucide="printer" style="width: 16px; height: 16px; display: inline-block; vertical-align: middle; margin-right: 4px;"></i> Cetak Tiket</button>
        </div>
    </div>
</div>

<style>
    /* Premium Ticket Badge */
    .btn-ticket-badge {
        display: flex; 
        gap: 8px; 
        font-family: monospace; 
        font-size: 0.85rem; 
        background: #F8FAFC; 
        padding: 8px 14px; 
        border-radius: var(--radius-md); 
        border: 1px solid var(--glass-border); 
        width: fit-content; 
        text-align: left; 
        cursor: pointer; 
        align-items: center; 
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .btn-ticket-badge:hover {
        background: var(--slate-100);
        border-color: var(--ocean-500);
        box-shadow: 0 0 12px rgba(6, 182, 212, 0.15);
        transform: translateY(-1px);
    }

    /* Modal Styling */
    .ticket-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(8, 12, 24, 0.85);
        backdrop-filter: blur(8px);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
        padding: 20px;
    }
    .ticket-modal.active {
        opacity: 1;
        pointer-events: all;
    }
    .boarding-pass {
        background: linear-gradient(145deg, #0b1528 0%, #060b13 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: var(--radius-lg);
        width: 100%;
        max-width: 520px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
        overflow: hidden;
        position: relative;
        transform: scale(0.95);
        transition: transform 0.3s ease;
    }
    .ticket-modal.active .boarding-pass {
        transform: scale(1);
    }

    .boarding-pass-header {
        background: linear-gradient(90deg, rgba(6, 182, 212, 0.15), rgba(8, 47, 73, 0.3));
        padding: 18px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .boarding-pass-body {
        padding: 24px;
    }

    .boarding-pass-footer {
        padding: 16px 24px;
        background: rgba(255, 255, 255, 0.01);
        border-top: 1px dashed rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Print Layout Override */
    @media print {
        body * {
            visibility: hidden !important;
        }
        #boardingPassModal, #boardingPassModal * {
            visibility: visible !important;
        }
        #boardingPassModal {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            height: auto !important;
            background: white !important;
            backdrop-filter: none !important;
            padding: 0 !important;
            display: flex !important;
            justify-content: center !important;
            align-items: flex-start !important;
            opacity: 1 !important;
        }
        .boarding-pass {
            border: 2px solid #000000 !important;
            box-shadow: none !important;
            background: white !important;
            color: black !important;
            max-width: 600px !important;
            transform: none !important;
            border-radius: 0 !important;
            margin: 40px auto !important;
        }
        .boarding-pass-header {
            background: #e2e8f0 !important;
            border-bottom: 2px solid #000000 !important;
        }
        .boarding-pass-header strong, .boarding-pass-header span {
            color: black !important;
        }
        .boarding-pass-body {
            background: white !important;
            color: black !important;
        }
        .boarding-pass-body strong, .boarding-pass-body span, .boarding-pass-body div {
            color: black !important;
        }
        .boarding-pass-body div[style*="background"] {
            background: #f8fafc !important;
            border: 1px solid #000000 !important;
        }
        .boarding-pass-body div[style*="border-top"] {
            border-top: 2px dashed #000000 !important;
        }
        .boarding-pass-footer {
            display: none !important;
        }
    }
</style>

<script>
    function showBoardingPass(ticketCode, passengerName, passengerNik, origin, destination, shipName, date, time, ticketClass, seatNumber) {
        document.getElementById('modalTicketCodeHeader').innerText = ticketCode;
        document.getElementById('modalOrigin').innerText = origin.toUpperCase();
        document.getElementById('modalDestination').innerText = destination.toUpperCase();
        document.getElementById('modalShipName').innerText = shipName;
        document.getElementById('modalDepartureDate').innerText = date;
        document.getElementById('modalDepartureTime').innerText = time + ' WIB';
        document.getElementById('modalClassSeat').innerText = ticketClass + ' - Kursi ' + seatNumber;
        document.getElementById('modalPassengerName').innerText = passengerName;
        document.getElementById('modalPassengerNik').innerText = passengerNik;
        
        // Generate real QR code image source using free API
        const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' + encodeURIComponent(ticketCode);
        document.getElementById('modalQrImage').src = qrUrl;

        // Open modal
        document.getElementById('boardingPassModal').classList.add('active');
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    function closeBoardingPass(event) {
        document.getElementById('boardingPassModal').classList.remove('active');
    }
</script>
@endsection
