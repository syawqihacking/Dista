@extends('layouts.app')
@section('title', 'Detail Jadwal Kapal - PT Sumekar')

@section('content')
<section class="section">
    <div class="section-inner" style="max-width: 1000px;">
        <a href="{{ route('jadwal.index') }}" class="btn btn-ghost btn-sm" style="margin-bottom: 28px; border-radius: var(--radius-full);">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Kembali ke Jadwal
        </a>

        {{-- Beautiful booking step progress indicator --}}
        <div class="stepper">
            <div class="stepper-step active">
                <div class="step-num">1</div>
                <div class="step-text">Detail Jadwal</div>
            </div>
            <div class="stepper-line"></div>
            <div class="stepper-step">
                <div class="step-num">2</div>
                <div class="step-text">Isi Data Diri</div>
            </div>
            <div class="stepper-line"></div>
            <div class="stepper-step">
                <div class="step-num">3</div>
                <div class="step-text">Pembayaran</div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start;">
            {{-- Left Column: Details --}}
            <div style="display: flex; flex-direction: column; gap: 24px;">
                {{-- Trip Summary Card --}}
                <div class="glass-card" style="padding: 32px; border-radius: var(--radius-xl);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid var(--slate-200); padding-bottom: 20px;">
                        <div>
                            <span class="badge badge-info" style="margin-bottom: 6px;">Detail Penyeberangan</span>
                            <h2 style="font-size: 2rem; color: var(--navy-900); font-weight: 800;">{{ $schedule->route->origin_port }} → {{ $schedule->route->destination_port }}</h2>
                        </div>
                        <div style="text-align: right;">
                            <span style="font-size: 0.85rem; color: var(--slate-500); font-weight: 600; text-transform: uppercase;">Kode Rute</span>
                            <div style="font-weight: 800; color: var(--ocean-600); font-size: 1.2rem; margin-top: 4px;">{{ $schedule->route->origin_code }} → {{ $schedule->route->destination_code }}</div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 28px;">
                        <div>
                            <div style="font-size: 0.85rem; color: var(--slate-500); margin-bottom: 6px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                                <i data-lucide="calendar" style="width: 16px; height: 16px; color: var(--ocean-500);"></i>
                                <span>TANGGAL PERJALANAN</span>
                            </div>
                            <div style="font-size: 1.2rem; font-weight: 800; color: var(--navy-900);">
                                {{ $schedule->departure_date->translatedFormat('l, d F Y') }}
                            </div>
                        </div>
                        <div>
                            <div style="font-size: 0.85rem; color: var(--slate-500); margin-bottom: 6px; font-weight: 600; display: flex; align-items: center; gap: 6px;">
                                <i data-lucide="clock" style="width: 16px; height: 16px; color: var(--ocean-500);"></i>
                                <span>JAM KEBERANGKATAN</span>
                            </div>
                            <div style="font-size: 1.2rem; font-weight: 800; color: var(--navy-900);">
                                {{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB
                            </div>
                            @if($schedule->arrival_time)
                                <div style="font-size: 0.85rem; color: var(--slate-500); margin-top: 6px; font-weight: 500;">
                                    Estimasi Tiba: <strong style="color: var(--navy-900);">{{ \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') }} WIB</strong> (Durasi: {{ $schedule->route->formatted_duration }})
                                </div>
                            @endif
                        </div>
                    </div>

                    <div style="border-top: 1px solid var(--slate-200); padding-top: 24px;">
                        <h4 style="color: var(--navy-900); margin-bottom: 16px; font-size: 1.15rem; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                            <i data-lucide="ship" style="color: var(--ocean-500);"></i>
                            <span>Spesifikasi Armada</span>
                        </h4>
                        
                        <div style="display: flex; gap: 24px; align-items: center; flex-wrap: wrap;">
                            @if($schedule->ship->image_path)
                                <img src="{{ asset('storage/' . $schedule->ship->image_path) }}" alt="{{ $schedule->ship->name }}" style="width: 120px; height: 90px; object-fit: cover; border-radius: var(--radius-md); border: 1px solid var(--slate-200);">
                            @else
                                <div style="width: 120px; height: 90px; background: var(--slate-100); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; border: 1px solid var(--slate-200);">
                                    <i data-lucide="ship" style="width: 32px; height: 32px; color: var(--slate-400);"></i>
                                </div>
                            @endif
                            <div style="flex: 1; min-width: 250px;">
                                <div style="font-weight: 800; color: var(--navy-900); font-size: 1.25rem;">{{ $schedule->ship->name }}</div>
                                <div style="font-size: 0.85rem; color: var(--ocean-600); font-weight: 700; text-transform: uppercase; margin-top: 2px;">{{ $schedule->ship->type }}</div>
                                <p style="font-size: 0.9rem; color: var(--slate-600); margin-top: 8px; line-height: 1.5;">{{ $schedule->ship->description ?? 'Kapal penumpang berstandar nasional yang dirawat secara berkala demi menjamin keamanan dan kenyamanan penyeberangan Anda.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Ticket Classes & Pricing --}}
                <div class="glass-card" style="padding: 32px; border-radius: var(--radius-xl);">
                    <h3 style="font-size: 1.3rem; color: var(--navy-900); margin-bottom: 24px; font-weight: 800;">Daftar Kelas & Harga Tiket</h3>
                    
                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        {{-- Ekonomi --}}
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #F8FAFC; border: 1px solid var(--slate-200); border-radius: var(--radius-lg); flex-wrap: wrap; gap: 16px;">
                            <div>
                                <div style="font-weight: 800; color: var(--navy-900); font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                                    <span>Kelas Ekonomi</span>
                                    <span style="font-size: 0.75rem; background: var(--ocean-100); color: var(--ocean-600); padding: 2px 8px; border-radius: var(--radius-sm); font-weight: 700;">Standar</span>
                                </div>
                                <div style="font-size: 0.85rem; color: var(--slate-500); margin-top: 4px; font-weight: 600;">
                                    Sisa Kursi: <span style="color: {{ $schedule->available_economy > 10 ? 'var(--emerald-500)' : 'var(--amber-500)' }}">{{ $schedule->available_economy }} Kursi</span>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 1.6rem; font-weight: 900; color: var(--ocean-600);">Rp {{ number_format($schedule->price_economy, 0, ',', '.') }}</div>
                                <span style="font-size: 0.75rem; color: var(--slate-500); font-weight: 600;">per orang</span>
                            </div>
                        </div>

                        {{-- Bisnis --}}
                        @if($schedule->price_business > 0)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #F8FAFC; border: 1px solid var(--slate-200); border-radius: var(--radius-lg); flex-wrap: wrap; gap: 16px;">
                            <div>
                                <div style="font-weight: 800; color: var(--navy-900); font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                                    <span>Kelas Bisnis</span>
                                    <span style="font-size: 0.75rem; background: var(--amber-100); color: var(--amber-500); padding: 2px 8px; border-radius: var(--radius-sm); font-weight: 700;">Premium</span>
                                </div>
                                <div style="font-size: 0.85rem; color: var(--slate-500); margin-top: 4px; font-weight: 600;">
                                    Sisa Kursi: <span style="color: {{ $schedule->available_business > 10 ? 'var(--emerald-500)' : 'var(--amber-500)' }}">{{ $schedule->available_business }} Kursi</span>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 1.6rem; font-weight: 900; color: var(--ocean-600);">Rp {{ number_format($schedule->price_business, 0, ',', '.') }}</div>
                                <span style="font-size: 0.75rem; color: var(--slate-500); font-weight: 600;">per orang</span>
                            </div>
                        </div>
                        @endif

                        {{-- VIP --}}
                        @if($schedule->price_vip > 0)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #F8FAFC; border: 1px solid var(--slate-200); border-radius: var(--radius-lg); flex-wrap: wrap; gap: 16px;">
                            <div>
                                <div style="font-weight: 800; color: var(--navy-900); font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                                    <span>Kelas VIP</span>
                                    <span style="font-size: 0.75rem; background: var(--emerald-100); color: var(--emerald-500); padding: 2px 8px; border-radius: var(--radius-sm); font-weight: 700;">Eksklusif</span>
                                </div>
                                <div style="font-size: 0.85rem; color: var(--slate-500); margin-top: 4px; font-weight: 600;">
                                    Sisa Kursi: <span style="color: {{ $schedule->available_vip > 5 ? 'var(--emerald-500)' : 'var(--amber-500)' }}">{{ $schedule->available_vip }} Kursi</span>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 1.6rem; font-weight: 900; color: var(--ocean-600);">Rp {{ number_format($schedule->price_vip, 0, ',', '.') }}</div>
                                <span style="font-size: 0.75rem; color: var(--slate-500); font-weight: 600;">per orang</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Right Column: Booking Box --}}
            <div class="glass-card" style="padding: 36px 32px; position: sticky; top: 100px; border-radius: var(--radius-xl);">
                <h3 style="font-size: 1.3rem; color: var(--navy-900); margin-bottom: 12px; font-weight: 800;">Reservasi Tiket</h3>
                <p style="font-size: 0.9rem; color: var(--slate-600); margin-bottom: 24px; line-height: 1.6;">Pemesanan mudah, aman, dan langsung diproses secara instan di sistem kami.</p>
                
                @auth
                    <form action="{{ route('pemesanan.create') }}" method="GET">
                        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                        <button type="submit" class="btn btn-primary btn-block btn-lg" style="border-radius: var(--radius-full); font-weight: 800; font-size: 1rem;">
                            Pesan Sekarang <i data-lucide="chevron-right" style="width: 20px; height: 20px;"></i>
                        </button>
                    </form>
                @else
                    <div style="background: var(--slate-50); border: 1px dashed var(--slate-300); border-radius: var(--radius-lg); padding: 24px; text-align: center;">
                        <i data-lucide="info" style="width: 32px; height: 32px; color: var(--ocean-500); margin: 0 auto 12px; display: block;"></i>
                        <p style="font-size: 0.9rem; color: var(--slate-700); margin-bottom: 18px; line-height: 1.5;">Anda wajib masuk ke akun PT Sumekar Anda untuk melanjutkan pemesanan tiket.</p>
                        <a href="{{ route('login') }}" class="btn btn-primary btn-block btn-sm" style="border-radius: var(--radius-full);">
                            <i data-lucide="log-in" style="width: 16px; height: 16px;"></i> Log In / Masuk
                        </a>
                    </div>
                @endauth

                <div style="margin-top: 28px; border-top: 1px solid var(--slate-200); padding-top: 20px; display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: flex; gap: 12px; font-size: 0.8rem; color: var(--slate-500); line-height: 1.4;">
                        <i data-lucide="shield-check" style="color: var(--emerald-500); width: 18px; height: 18px; flex-shrink: 0;"></i>
                        <span>Setiap tiket resmi PT Sumekar dilindungi penuh oleh asuransi Jasa Raharja.</span>
                    </div>
                    <div style="display: flex; gap: 12px; font-size: 0.8rem; color: var(--slate-500); line-height: 1.4;">
                        <i data-lucide="clock" style="color: var(--ocean-500); width: 18px; height: 18px; flex-shrink: 0;"></i>
                        <span>Batas transfer dan upload bukti bayar adalah 24 jam setelah tiket dipesan.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
