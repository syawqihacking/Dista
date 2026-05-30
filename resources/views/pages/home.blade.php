@extends('layouts.app')
@section('title', 'PT Sumekar - Pesan Tiket Kapal Tanpa Ribet')

@section('content')
{{-- HERO SECTION --}}
<section class="hero">
    <div class="section-inner" style="max-width: 1100px; position: relative; z-index: 10;">
        <h1 class="hero-title animate-fade-in-up" style="margin-bottom: 24px;">Pesan Tiket Kapal<br><span>Tanpa Ribet & Cepat</span></h1>
        <p class="hero-subtitle animate-fade-in-up">Nikmati konektivitas pelayaran laut terbaik di Madura dan seluruh kepulauan Sumenep bersama armada andalan PT Sumekar. Cepat, aman, dan berlisensi penuh.</p>
        
        {{-- Search Card (Glassmorphism Light) --}}
        <div class="search-box glass-card animate-fade-in-up" style="border-radius: var(--radius-xl); padding: 36px;">
            <form action="{{ route('jadwal.index') }}" method="GET">
                <div class="search-grid">
                    <div class="search-field">
                        <label>
                            <i data-lucide="map-pin" style="width: 16px; height: 16px; color: var(--ocean-500)"></i>
                            <span>Pilih Rute Perjalanan</span>
                        </label>
                        <select name="route_id" required style="border-radius: var(--radius-md); font-family: var(--font-body);">
                            <option value="">Cari rute keberangkatan...</option>
                            @foreach($popularRoutes as $route)
                                <option value="{{ $route->id }}">{{ $route->origin_port }} ({{ $route->origin_code }}) → {{ $route->destination_port }} ({{ $route->destination_code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="search-field">
                        <label>
                            <i data-lucide="calendar" style="width: 16px; height: 16px; color: var(--ocean-500)"></i>
                            <span>Tanggal Pergi</span>
                        </label>
                        <input type="date" name="date" min="{{ date('Y-m-d') }}" required style="border-radius: var(--radius-md); font-family: var(--font-body);">
                    </div>
                    <div class="search-field">
                        <button type="submit" class="btn btn-primary btn-block" style="height: 52px; font-size: 1rem; border-radius: var(--radius-full);"><i data-lucide="search" style="width:18px;height:18px"></i> Cari Jadwal</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- STATS / FEATURES SECTION --}}
<section class="section" style="padding-top:0">
    <div class="section-inner">
        <div class="stats-grid">
            <div class="stat-card animate-fade-in-up" style="border-radius: var(--radius-xl); padding: 40px 24px;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--ocean-100); color: var(--ocean-600); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 8px 16px rgba(6, 182, 212, 0.15);">
                    <i data-lucide="ship" style="width: 28px; height: 28px;"></i>
                </div>
                <div class="stat-number">{{ $totalShips }}+ Kapal</div>
                <div class="stat-label">Armada Feri & Cepat Aktif</div>
            </div>
            <div class="stat-card animate-fade-in-up" style="border-radius: var(--radius-xl); padding: 40px 24px;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--emerald-100); color: var(--emerald-500); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 8px 16px rgba(16, 185, 129, 0.15);">
                    <i data-lucide="compass" style="width: 28px; height: 28px;"></i>
                </div>
                <div class="stat-number">{{ $totalRoutes }}+ Rute</div>
                <div class="stat-label">Lintasan Penyeberangan Pilihan</div>
            </div>
            <div class="stat-card animate-fade-in-up" style="border-radius: var(--radius-xl); padding: 40px 24px;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(99, 102, 241, 0.1); color: rgb(99, 102, 241); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 8px 16px rgba(99, 102, 241, 0.15);">
                    <i data-lucide="users" style="width: 28px; height: 28px;"></i>
                </div>
                <div class="stat-number">{{ number_format($totalUsers) }}+</div>
                <div class="stat-label">Pelanggan Puas & Terdaftar</div>
            </div>
            <div class="stat-card animate-fade-in-up" style="border-radius: var(--radius-xl); padding: 40px 24px;">
                <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--amber-100); color: var(--amber-500); display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 8px 16px rgba(245, 158, 11, 0.15);">
                    <i data-lucide="shield-check" style="width: 28px; height: 28px;"></i>
                </div>
                <div class="stat-number">100% Aman</div>
                <div class="stat-label">Proteksi Asuransi Jasa Raharja</div>
            </div>
        </div>
    </div>
</section>

{{-- POPULAR ROUTES --}}
<section class="section" style="background: #FFFFFF; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0;">
    <div class="section-inner">
        <h2 class="section-title">Destinasi Populer</h2>
        <p class="section-subtitle">Jelajahi rute penyeberangan kepulauan yang paling sering dikunjungi</p>
        
        <div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 40px; align-items: start;">
            {{-- Big featured route card --}}
            @if($popularRoutes->count() > 0)
                @php $firstRoute = $popularRoutes->first(); @endphp
                <div class="glass-card" style="padding: 0; overflow: hidden; border-radius: var(--radius-xl); box-shadow: var(--shadow-lg); position: relative; min-height: 440px; display: flex; flex-direction: column; justify-content: flex-end;">
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(11,25,44,0.92) 100%), url('https://images.unsplash.com/photo-1544735716-392fe2489ffa?auto=format&fit=crop&w=800&q=80') no-repeat center center; background-size: cover; z-index: 1;"></div>
                    <div style="position: relative; z-index: 2; padding: 40px; color: #FFFFFF;">
                        <span style="background: var(--ocean-500); color: #FFFFFF; padding: 6px 14px; border-radius: var(--radius-full); font-size: 0.8rem; font-weight: 800; text-transform: uppercase; margin-bottom: 16px; display: inline-block; letter-spacing: 0.5px;">RUTE LINTASAN UTAMA</span>
                        <h3 style="font-size: 2.4rem; color: #FFFFFF; margin-bottom: 10px; font-weight: 800;">{{ $firstRoute->origin_port }} &mdash; {{ $firstRoute->destination_port }}</h3>
                        <p style="color: var(--slate-300); font-size: 0.95rem; margin-bottom: 28px; line-height: 1.6;">Nikmati keindahan perairan Sumenep dengan kenyamanan berlayar kelas VIP/Ferry utama. Durasi perjalanan reguler sekitar {{ $firstRoute->formatted_duration }}.</p>
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                            <div>
                                <span style="font-size: 0.8rem; color: var(--slate-400); display: block; text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px;">Mulai Dari</span>
                                <strong style="font-size: 1.8rem; color: var(--ocean-300); font-weight: 900;">Rp {{ number_format($firstRoute->schedules->min('price_economy') ?? 85000, 0, ',', '.') }}</strong>
                            </div>
                            <a href="{{ route('jadwal.index', ['route_id' => $firstRoute->id]) }}" class="btn btn-primary" style="border-radius: var(--radius-full);">Cek Jadwal Kapal</a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Other popular routes list --}}
            <div style="display: flex; flex-direction: column; gap: 20px;">
                @foreach($popularRoutes->skip(1)->take(3) as $route)
                    <div class="glass-card" style="padding: 24px; display: flex; justify-content: space-between; align-items: center; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm); border: 1px solid var(--slate-200);">
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                                <strong style="font-size: 1.2rem; color: var(--navy-900);">{{ $route->origin_port }}</strong>
                                <i data-lucide="arrow-right" style="width: 18px; height: 18px; color: var(--ocean-500)"></i>
                                <strong style="font-size: 1.2rem; color: var(--navy-900);">{{ $route->destination_port }}</strong>
                            </div>
                            <div style="font-size: 0.85rem; color: var(--slate-500); display: flex; gap: 16px;">
                                <span><i data-lucide="clock" style="width: 14px; height: 14px; display: inline-block; vertical-align: middle; margin-right: 4px; color: var(--ocean-500)"></i> {{ $route->formatted_duration }}</span>
                                <span><i data-lucide="milestone" style="width: 14px; height: 14px; display: inline-block; vertical-align: middle; margin-right: 4px; color: var(--ocean-500)"></i> {{ $route->distance_km }} km</span>
                            </div>
                        </div>
                        <div style="text-align: right; display: flex; flex-direction: column; gap: 10px; align-items: flex-end;">
                            <span style="font-size: 1.2rem; font-weight: 800; color: var(--ocean-600);">Rp {{ number_format($route->schedules->min('price_economy') ?? 45000, 0, ',', '.') }}</span>
                            <a href="{{ route('jadwal.index', ['route_id' => $route->id]) }}" class="btn btn-ghost btn-sm" style="border-radius: var(--radius-full);">Cari Tiket</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- UPCOMING SCHEDULES --}}
<section class="section">
    <div class="section-inner">
        <h2 class="section-title">Jadwal Keberangkatan Terdekat</h2>
        <p class="section-subtitle">Pelayaran reguler terjadwal terdekat untuk perjalanan laut Anda</p>
        
        <div class="schedule-list">
            @forelse($upcomingSchedules as $schedule)
                <div class="schedule-card-item" style="border-radius: var(--radius-xl);">
                    {{-- Route Flow Info --}}
                    <div class="schedule-route-flow">
                        <div class="route-node">
                            <div class="route-time">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB</div>
                            <div class="route-port" style="color: var(--navy-900); font-weight: 700;">{{ $schedule->route->origin_port }}</div>
                        </div>
                        
                        <div class="route-line-connector"></div>
                        
                        <div class="route-node">
                            <div class="route-time">{{ $schedule->arrival_time ? \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') . ' WIB' : '-' }}</div>
                            <div class="route-port" style="color: var(--navy-900); font-weight: 700;">{{ $schedule->route->destination_port }}</div>
                        </div>
                    </div>
                    
                    {{-- Ship Metadata --}}
                    <div class="schedule-ship-meta">
                        <div class="ship-name">{{ $schedule->ship->name }}</div>
                        <div>
                            <span class="ship-type-tag" style="border-radius: var(--radius-sm);">{{ $schedule->ship->type }}</span>
                        </div>
                        <div class="ship-date-meta">
                            <i data-lucide="calendar" style="width: 16px; height: 16px; color: var(--ocean-500)"></i>
                            <span>{{ $schedule->departure_date->translatedFormat('d M Y') }}</span>
                        </div>
                    </div>
                    
                    {{-- Pricing & Booking Button --}}
                    <div class="schedule-pricing-action">
                        <div class="price-box">
                            <div class="price-class-title">Mulai Dari (Ekonomi)</div>
                            <div class="price-amount">Rp {{ number_format($schedule->price_economy, 0, ',', '.') }}</div>
                        </div>
                        
                        <div class="schedule-actions-row" style="align-items: center; gap: 12px;">
                            @if($schedule->status === 'aktif')
                                <span class="badge badge-success">Tersedia</span>
                                <a href="{{ route('jadwal.show', $schedule->id) }}" class="btn btn-primary btn-sm" style="border-radius: var(--radius-full);">Pesan Tiket</a>
                            @else
                                <span class="badge badge-danger">Penuh</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="glass-card" style="padding: 60px; text-align: center; color: var(--slate-500); border-radius: var(--radius-xl);">
                    <i data-lucide="calendar-x" style="width: 56px; height: 56px; margin: 0 auto 20px; color: var(--slate-400); display: block;"></i>
                    <strong style="color: var(--navy-900); font-size: 1.1rem; display: block; margin-bottom: 6px;">Belum Ada Jadwal Terdekat</strong>
                    <span style="font-size: 0.9rem;">Saat ini belum ada jadwal berlayar yang dipublikasikan dalam waktu dekat.</span>
                </div>
            @endforelse
        </div>
        
        <div style="text-align: center; margin-top: 48px;">
            <a href="{{ route('jadwal.index') }}" class="btn btn-ghost" style="border-radius: var(--radius-full);"><i data-lucide="calendar-days" style="width:18px;height:18px"></i> Lihat Seluruh Jadwal Kapal</a>
        </div>
    </div>
</section>

{{-- WHY CHOOSE US --}}
<section class="section" style="background: #FFFFFF; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0;">
    <div class="section-inner">
        <h2 class="section-title">Mengapa Memilih PT Sumekar?</h2>
        <p class="section-subtitle">Layanan pelayaran profesional demi menjamin kelancaran penyeberangan Anda</p>
        
        <div class="steps-grid" style="grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 32px;">
            <div class="step-card glass-card" style="padding: 40px 32px; border-radius: var(--radius-xl);">
                <div style="width: 56px; height: 56px; border-radius: var(--radius-md); background: var(--ocean-100); color: var(--ocean-600); display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
                    <i data-lucide="zap" style="width: 26px; height: 26px;"></i>
                </div>
                <h3 style="font-size: 1.3rem; margin-bottom: 12px; color: var(--navy-900);">Pemesanan Tiket Kilat</h3>
                <p style="color: var(--slate-600); line-height: 1.6; font-size: 0.95rem;">Cukup pilih jadwal, isi data KTP penumpang, lakukan transfer pembayaran, dan tiket digital langsung terbit.</p>
            </div>
            
            <div class="step-card glass-card" style="padding: 40px 32px; border-radius: var(--radius-xl);">
                <div style="width: 56px; height: 56px; border-radius: var(--radius-md); background: var(--emerald-100); color: var(--emerald-500); display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
                    <i data-lucide="shield-check" style="width: 26px; height: 26px;"></i>
                </div>
                <h3 style="font-size: 1.3rem; margin-bottom: 12px; color: var(--navy-900);">Asuransi & Proteksi Penuh</h3>
                <p style="color: var(--slate-600); line-height: 1.6; font-size: 0.95rem;">Seluruh perjalanan laut terjamin secara hukum dan diasuransikan resmi melalui kemitraan dengan Jasa Raharja.</p>
            </div>
            
            <div class="step-card glass-card" style="padding: 40px 32px; border-radius: var(--radius-xl);">
                <div style="width: 56px; height: 56px; border-radius: var(--radius-md); background: rgba(99, 102, 241, 0.1); color: rgb(99, 102, 241); display: flex; align-items: center; justify-content: center; margin-bottom: 24px;">
                    <i data-lucide="tv" style="width: 26px; height: 26px;"></i>
                </div>
                <h3 style="font-size: 1.3rem; margin-bottom: 12px; color: var(--navy-900);">Kabin Bersih & Nyaman</h3>
                <p style="color: var(--slate-600); line-height: 1.6; font-size: 0.95rem;">Dapatkan pengalaman pelayaran tenang dengan pendingin udara (AC), kantin, kursi rebah, serta toilet bersih di atas kapal.</p>
            </div>
        </div>
    </div>
</section>

{{-- 4 EASY STEPS --}}
<section class="section">
    <div class="section-inner">
        <h2 class="section-title">Mudahnya Pesan Tiket</h2>
        <p class="section-subtitle">Alur sederhana pemesanan tiket perjalanan kapal laut Kabupaten Sumenep</p>
        
        <div class="steps-grid">
            <div class="step-card glass-card" style="border-radius: var(--radius-xl); padding: 36px 28px;">
                <h3 style="color: var(--navy-900); font-weight: 800;">1. Cari & Pilih Rute</h3>
                <p style="color: var(--slate-600); font-size: 0.9rem; line-height: 1.6; margin-top: 8px;">Tentukan rute pelabuhan keberangkatan, tujuan, serta tanggal pergi kapal yang Anda kehendaki.</p>
            </div>
            <div class="step-card glass-card" style="border-radius: var(--radius-xl); padding: 36px 28px;">
                <h3 style="color: var(--navy-900); font-weight: 800;">2. Isi Formulir Penumpang</h3>
                <p style="color: var(--slate-600); font-size: 0.9rem; line-height: 1.6; margin-top: 8px;">Masukkan detail data diri calon penumpang (Nama, NIK identitas KTP) dengan benar dan akurat.</p>
            </div>
            <div class="step-card glass-card" style="border-radius: var(--radius-xl); padding: 36px 28px;">
                <h3 style="color: var(--navy-900); font-weight: 800;">3. Lakukan Pembayaran</h3>
                <p style="color: var(--slate-600); font-size: 0.9rem; line-height: 1.6; margin-top: 8px;">Kirim transfer bank ke rekening resmi kami, lalu unggah bukti transfer pembayaran di halaman pemesanan.</p>
            </div>
            <div class="step-card glass-card" style="border-radius: var(--radius-xl); padding: 36px 28px;">
                <h3 style="color: var(--navy-900); font-weight: 800;">4. Dapatkan E-Tiket QR</h3>
                <p style="color: var(--slate-600); font-size: 0.9rem; line-height: 1.6; margin-top: 8px;">Tiket digital resmi berformat QR Code diterbitkan seketika setelah pembayaran terverifikasi oleh sistem.</p>
            </div>
        </div>
    </div>
</section>
@endsection
