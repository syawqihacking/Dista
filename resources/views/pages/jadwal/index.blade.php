@extends('layouts.app')
@section('title', 'Jadwal Keberangkatan Kapal - PT Sumekar')

@section('content')
{{-- Elegant Banner --}}
<section class="page-header header-jadwal">
    <div class="section-inner">
        <h1 style="font-size: 2.6rem; color: var(--navy-900); margin-bottom: 8px; font-weight: 800;">Jadwal Keberangkatan</h1>
        <p style="color: var(--slate-500); max-width: 600px; margin: 0 auto 28px;">Cari dan booking tiket kapal laut penyeberangan kepulauan Sumenep secara online.</p>
        
        {{-- Modern Filter Box matching the second mockup --}}
        <div class="glass-card" style="max-width: 900px; margin: 0 auto; padding: 28px; border-radius: var(--radius-xl); box-shadow: var(--shadow-lg);">
            <form action="{{ route('jadwal.index') }}" method="GET">
                <div class="search-grid">
                    <div class="search-field">
                        <label>
                            <i data-lucide="compass" style="width:16px;height:16px;color:var(--ocean-500)"></i> 
                            <span>Pilih Rute Pelayaran</span>
                        </label>
                        <select name="route_id" style="border-radius: var(--radius-md); font-family: var(--font-body);">
                            <option value="">Semua Lintasan Penyeberangan</option>
                            @foreach($routes as $r)
                                <option value="{{ $r->id }}" {{ request('route_id') == $r->id ? 'selected' : '' }}>
                                    {{ $r->origin_port }} → {{ $r->destination_port }} ({{ $r->formatted_duration }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="search-field">
                        <label>
                            <i data-lucide="calendar" style="width:16px;height:16px;color:var(--ocean-500)"></i>
                            <span>Tanggal Pergi</span>
                        </label>
                        <input type="date" name="date" value="{{ request('date') }}" min="{{ date('Y-m-d') }}" style="border-radius: var(--radius-md); font-family: var(--font-body);">
                    </div>
                    <div class="search-field" style="display: flex; gap: 8px;">
                        <button type="submit" class="btn btn-primary" style="flex: 1; height: 50px; font-weight: 700; border-radius: var(--radius-full);"><i data-lucide="search" style="width: 18px; height: 18px;"></i> Cari</button>
                        @if(request()->anyFilled(['route_id', 'date']))
                            <a href="{{ route('jadwal.index') }}" class="btn btn-ghost" style="height: 50px; border-radius: var(--radius-full); padding: 0 16px; display: flex; align-items: center; justify-content: center;" title="Reset Filter"><i data-lucide="rotate-ccw" style="width: 18px; height: 18px;"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

{{-- Main schedule listings --}}
<section class="section" style="padding-top: 50px;">
    <div class="section-inner" style="max-width: 960px;">
        <h2 style="font-size: 1.5rem; color: var(--navy-900); margin-bottom: 28px; display: flex; align-items: center; gap: 10px;">
            <i data-lucide="anchor" style="color: var(--ocean-500); width: 24px; height: 24px;"></i>
            <span>Hasil Pencarian Jadwal Terkini</span>
        </h2>
        
        <div class="schedule-list">
            @forelse($schedules as $schedule)
                <div class="schedule-card-item" style="border-radius: var(--radius-xl); padding: 32px;">
                    {{-- Left side: Route detail dots layout --}}
                    <div class="schedule-route-flow">
                        <div class="route-node">
                            <div class="route-time" style="font-size: 1.6rem; font-weight: 900; color: var(--navy-900);">{{ \Carbon\Carbon::parse($schedule->departure_time)->format('H:i') }} WIB</div>
                            <div class="route-port" style="font-weight: 700; color: var(--slate-700);">{{ $schedule->route->origin_port }}</div>
                        </div>
                        
                        <div class="route-line-connector"></div>
                        
                        <div class="route-node">
                            <div class="route-time" style="font-size: 1.6rem; font-weight: 900; color: var(--navy-900);">{{ $schedule->arrival_time ? \Carbon\Carbon::parse($schedule->arrival_time)->format('H:i') . ' WIB' : '-' }}</div>
                            <div class="route-port" style="font-weight: 700; color: var(--slate-700);">{{ $schedule->route->destination_port }}</div>
                        </div>
                    </div>
                    
                    {{-- Middle side: Ship meta details --}}
                    <div class="schedule-ship-meta">
                        <div class="ship-name" style="font-size: 1.2rem; font-weight: 800; color: var(--navy-900);">{{ $schedule->ship->name }}</div>
                        <div>
                            <span class="ship-type-tag" style="border-radius: var(--radius-sm);">{{ $schedule->ship->type }}</span>
                        </div>
                        
                        <div class="ship-date-meta" style="margin-top: 10px;">
                            <i data-lucide="calendar" style="width: 16px; height: 16px; color: var(--ocean-500);"></i>
                            <span style="font-weight: 500;">{{ $schedule->departure_date->translatedFormat('d M Y') }}</span>
                        </div>
                    </div>
                    
                    {{-- Right side: Price, status and action --}}
                    <div class="schedule-pricing-action">
                        <div class="price-box">
                            <span class="price-class-title">Mulai (Kelas Ekonomi)</span>
                            <div class="price-amount" style="font-size: 1.8rem; font-weight: 900; color: var(--ocean-600);">Rp {{ number_format($schedule->price_economy, 0, ',', '.') }}</div>
                        </div>
                        
                        <div style="display: flex; flex-direction: column; gap: 12px; width: 100%;">
                            <div style="display: flex; justify-content: flex-end; align-items: center;">
                                @if($schedule->status === 'aktif')
                                    @php
                                        $avail = $schedule->available_economy;
                                    @endphp
                                    @if($avail <= 0)
                                        <span class="badge badge-danger">Habis</span>
                                    @elseif($avail < 15)
                                        <span class="badge badge-warning">Sisa {{ $avail }} Kursi</span>
                                    @else
                                        <span class="badge badge-success">Tersedia</span>
                                    @endif
                                @else
                                    <span class="badge badge-danger">Dibatalkan</span>
                                @endif
                            </div>
                            
                            <div class="schedule-actions-row" style="justify-content: flex-end; gap: 10px;">
                                <a href="{{ route('jadwal.show', $schedule->id) }}" class="btn btn-ghost btn-sm" style="border-radius: var(--radius-full); padding: 8px 18px;">Detail Rute</a>
                                
                                @if($schedule->status === 'aktif' && $schedule->available_economy > 0)
                                    <a href="{{ route('pemesanan.create', ['schedule_id' => $schedule->id]) }}" class="btn btn-primary btn-sm" style="border-radius: var(--radius-full); padding: 8px 24px;">Pesan Tiket</a>
                                @else
                                    <button class="btn btn-primary btn-sm" disabled style="opacity: 0.5; cursor: not-allowed; border-radius: var(--radius-full); padding: 8px 24px;">Habis</button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="glass-card" style="padding: 80px 20px; text-align: center; color: var(--slate-500); border-radius: var(--radius-xl);">
                    <i data-lucide="calendar-x" style="width: 64px; height: 64px; margin: 0 auto 20px; color: var(--slate-400); display: block;"></i>
                    <div style="font-weight: 800; font-size: 1.3rem; color: var(--navy-900); margin-bottom: 6px;">Jadwal Tidak Ditemukan</div>
                    <p style="font-size: 0.95rem; color: var(--slate-500);">Silakan coba pilih rute lain atau tanggal keberangkatan kapal yang berbeda.</p>
                </div>
            @endforelse
        </div>
        
        @if($schedules->hasPages())
            <div style="margin-top: 40px; display: flex; justify-content: center;">
                {{ $schedules->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
